<?php
/**
 * File: app/models/Vote.php
 * Purpose: casting votes (transaction) and reading AGGREGATE results.
 * Used by: VoteController, AdminController.
 *
 * BALLOT SECRECY (simplified academic design)
 *   No method in this class returns "which voter chose which candidate".
 *   - voter-facing/admin pages only receive: who voted in which election (no candidate),
 *     and per-candidate totals (no voter).
 *   Limitation: the `votes` table still stores voter_id together with candidate_id, because the
 *   assignment requires UNIQUE(election_id, voter_id). A database administrator could therefore
 *   link them. See README "Ballot secrecy" for the production-grade design.
 */
class Vote
{
    /**
     * Cast a vote inside a transaction.
     * Returns ['ok' => bool, 'message' => string, 'vote_id' => int|null].
     * All eligibility rules are re-checked here on the server.
     */
    public static function cast(int $electionId, int $candidateId, int $voterId): array
    {
        $pdo = Database::connection();
        try {
            $pdo->beginTransaction();

            // Lock the election row so status/date checks and the insert are consistent.
            $st = $pdo->prepare('SELECT * FROM elections WHERE election_id = ? FOR UPDATE');
            $st->execute([$electionId]);
            $election = $st->fetch();
            if (!$election) {
                $pdo->rollBack();
                return self::fail('That election does not exist.');
            }

            $state = Election::state($election);
            if ($state !== 'open') {
                $pdo->rollBack();
                $reasons = [
                    'draft'    => 'This election is not available for voting.',
                    'upcoming' => 'Voting for this election has not started yet.',
                    'ended'    => 'Voting for this election has ended.',
                    'closed'   => 'This election is closed. Votes can no longer be cast.',
                ];
                return self::fail($reasons[$state] ?? 'Voting is not open for this election.');
            }

            // The candidate must belong to THIS election.
            if (!Candidate::belongsToElection($candidateId, $electionId)) {
                $pdo->rollBack();
                return self::fail('The selected candidate is not part of this election.');
            }

            // Friendly duplicate check (the UNIQUE key below is the real guarantee).
            if (self::hasVoted($electionId, $voterId)) {
                $pdo->rollBack();
                return self::fail('You have already voted in this election.');
            }

            $ins = $pdo->prepare(
                'INSERT INTO votes (election_id, candidate_id, voter_id) VALUES (?, ?, ?)'
            );
            $ins->execute([$electionId, $candidateId, $voterId]);
            $voteId = (int) $pdo->lastInsertId();

            $pdo->commit();
            return ['ok' => true, 'message' => 'Your vote has been recorded.', 'vote_id' => $voteId];
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            // SQLSTATE 23000 = integrity constraint violation (e.g. duplicate vote from 2 tabs).
            if ($e->getCode() === '23000') {
                return self::fail('You have already voted in this election.');
            }
            error_log('Vote::cast failed: ' . $e->getMessage());
            return self::fail('Your vote could not be saved. Please try again.');
        }
    }

    private static function fail(string $message): array
    {
        return ['ok' => false, 'message' => $message, 'vote_id' => null];
    }

    public static function hasVoted(int $electionId, int $voterId): bool
    {
        $st = Database::connection()->prepare(
            'SELECT 1 FROM votes WHERE election_id = ? AND voter_id = ?'
        );
        $st->execute([$electionId, $voterId]);
        return (bool) $st->fetchColumn();
    }

    /** The vote receipt of a voter for an election: when they voted (NOT whom they chose). */
    public static function receipt(int $electionId, int $voterId): ?array
    {
        $st = Database::connection()->prepare(
            'SELECT vote_id, voted_at FROM votes WHERE election_id = ? AND voter_id = ?'
        );
        $st->execute([$electionId, $voterId]);
        return $st->fetch() ?: null;
    }

    /** Voting history of one voter. Deliberately has no candidate column. */
    public static function historyFor(int $voterId): array
    {
        $sql = 'SELECT v.vote_id, v.voted_at, e.election_id, e.title, e.status, e.results_published
                FROM votes v
                JOIN elections e ON e.election_id = v.election_id
                WHERE v.voter_id = ?
                ORDER BY v.voted_at DESC';
        $st = Database::connection()->prepare($sql);
        $st->execute([$voterId]);
        return $st->fetchAll();
    }

    // --------------------------------------------------------- RESULTS
    /**
     * Vote counts per candidate, calculated from the votes table (never typed in by hand).
     * Highest first; equal counts are ordered by name.
     */
    public static function countsForElection(int $electionId): array
    {
        $sql = 'SELECT c.candidate_id, c.full_name, c.position, COUNT(v.vote_id) AS vote_count
                FROM candidates c
                LEFT JOIN votes v
                       ON v.candidate_id = c.candidate_id AND v.election_id = c.election_id
                WHERE c.election_id = ?
                GROUP BY c.candidate_id, c.full_name, c.position
                ORDER BY vote_count DESC, c.full_name ASC';
        $st = Database::connection()->prepare($sql);
        $st->execute([$electionId]);
        return $st->fetchAll();
    }

    /**
     * Turn the raw counts into a result summary: totals, percentages, winner(s) and tie flag.
     * @return array{rows:array,total:int,top:int,winners:array,is_tie:bool,has_votes:bool}
     */
    public static function summarize(array $rows): array
    {
        $total = 0;
        foreach ($rows as $r) {
            $total += (int) $r['vote_count'];
        }
        $top = $rows ? (int) $rows[0]['vote_count'] : 0;

        $winners = [];
        foreach ($rows as $i => $r) {
            $rows[$i]['percent'] = $total > 0 ? round(((int) $r['vote_count'] / $total) * 100, 1) : 0.0;
            $rows[$i]['is_top']  = ($top > 0 && (int) $r['vote_count'] === $top);
            if ($rows[$i]['is_top']) {
                $winners[] = $r;
            }
        }
        return [
            'rows'      => $rows,
            'total'     => $total,
            'top'       => $top,
            'winners'   => $winners,
            'is_tie'    => count($winners) > 1,
            'has_votes' => $total > 0,
        ];
    }

    // ------------------------------------------------------- MONITORING
    /** Turnout per election: votes cast versus registered voters. */
    public static function turnoutPerElection(): array
    {
        $sql = "SELECT e.election_id, e.title, e.status, e.start_time, e.end_time,
                       COUNT(v.vote_id) AS votes_cast,
                       (SELECT COUNT(*) FROM users WHERE role = 'voter') AS total_voters
                FROM elections e
                LEFT JOIN votes v ON v.election_id = e.election_id
                GROUP BY e.election_id, e.title, e.status, e.start_time, e.end_time
                ORDER BY e.start_time DESC";
        return Database::connection()->query($sql)->fetchAll();
    }

    /** Latest voting activity: who voted where and when. Never includes the chosen candidate. */
    public static function recentActivity(int $limit = 50): array
    {
        $limit = max(1, min(200, $limit));
        $sql = "SELECT v.vote_id, v.voted_at, u.username, u.email, e.title AS election_title
                FROM votes v
                JOIN users u     ON u.user_id = v.voter_id
                JOIN elections e ON e.election_id = v.election_id
                ORDER BY v.voted_at DESC, v.vote_id DESC
                LIMIT $limit";                       // $limit is a clamped integer, not user text
        return Database::connection()->query($sql)->fetchAll();
    }
}
