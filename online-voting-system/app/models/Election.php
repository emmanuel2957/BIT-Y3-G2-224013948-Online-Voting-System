<?php
/**
 * File: app/models/Election.php
 * Purpose: database access and business rules for the `elections` table (CRUD + status).
 * Used by: ElectionController, VoteController, AdminController.
 *
 * "State" (what people see) is derived from the stored status AND the dates:
 *   draft     status = draft
 *   upcoming  status = active, but the start time has not arrived
 *   open      status = active and now is between start and end   <- the ONLY state that allows voting
 *   ended     status = active but the end time has passed
 *   closed    status = closed (stopped by the administrator)
 */
class Election
{
    /** Current moment in the database datetime format. */
    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    /** Work out the state of an election row. */
    public static function state(array $e, ?string $now = null): string
    {
        $now = $now ?? self::now();
        if ($e['status'] === 'draft') {
            return 'draft';
        }
        if ($e['status'] === 'closed') {
            return 'closed';
        }
        if ($now < $e['start_time']) {
            return 'upcoming';
        }
        if ($now > $e['end_time']) {
            return 'ended';
        }
        return 'open';
    }

    /** True when voting is over (closed by admin or end time passed). */
    public static function isFinished(array $e): bool
    {
        return in_array(self::state($e), ['closed', 'ended'], true);
    }

    public static function stateLabel(string $state): string
    {
        $labels = [
            'draft' => 'Draft', 'upcoming' => 'Upcoming', 'open' => 'Open for voting',
            'ended' => 'Ended', 'closed' => 'Closed',
        ];
        return $labels[$state] ?? $state;
    }

    // ------------------------------------------------------------ READ
    /** All elections with candidate and vote counts (admin list). */
    public static function all(): array
    {
        $sql = 'SELECT e.*,
                  (SELECT COUNT(*) FROM candidates c WHERE c.election_id = e.election_id) AS candidate_count,
                  (SELECT COUNT(*) FROM votes v WHERE v.election_id = e.election_id)      AS vote_count
                FROM elections e
                ORDER BY e.start_time DESC';
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM elections WHERE election_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Elections visible to a voter (everything except drafts) plus "has this voter voted?". */
    public static function forVoter(int $voterId): array
    {
        $sql = 'SELECT e.*,
                  (SELECT COUNT(*) FROM candidates c WHERE c.election_id = e.election_id) AS candidate_count,
                  EXISTS(SELECT 1 FROM votes v WHERE v.election_id = e.election_id AND v.voter_id = ?) AS has_voted
                FROM elections e
                WHERE e.status <> \'draft\'
                ORDER BY e.start_time DESC';
        $st = Database::connection()->prepare($sql);
        $st->execute([$voterId]);
        return $st->fetchAll();
    }

    /** Elections whose results have been officially published. */
    public static function published(): array
    {
        $sql = "SELECT e.*, (SELECT COUNT(*) FROM votes v WHERE v.election_id = e.election_id) AS vote_count
                FROM elections e
                WHERE e.results_published = 1
                ORDER BY e.end_time DESC";
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function candidateCount(int $id): int
    {
        $st = Database::connection()->prepare('SELECT COUNT(*) FROM candidates WHERE election_id = ?');
        $st->execute([$id]);
        return (int) $st->fetchColumn();
    }

    public static function voteCount(int $id): int
    {
        $st = Database::connection()->prepare('SELECT COUNT(*) FROM votes WHERE election_id = ?');
        $st->execute([$id]);
        return (int) $st->fetchColumn();
    }

    // ---------------------------------------------------------- CREATE
    public static function create(string $title, string $description, string $start, string $end): int
    {
        $st = Database::connection()->prepare(
            "INSERT INTO elections (title, description, start_time, end_time, status)
             VALUES (?, ?, ?, ?, 'draft')"
        );
        $st->execute([$title, $description, $start, $end]);
        return (int) Database::connection()->lastInsertId();
    }

    // ---------------------------------------------------------- UPDATE
    public static function update(int $id, string $title, string $description, string $start, string $end): void
    {
        $st = Database::connection()->prepare(
            'UPDATE elections SET title = ?, description = ?, start_time = ?, end_time = ? WHERE election_id = ?'
        );
        $st->execute([$title, $description, $start, $end, $id]);
    }

    public static function setStatus(int $id, string $status): void
    {
        $st = Database::connection()->prepare('UPDATE elections SET status = ? WHERE election_id = ?');
        $st->execute([$status, $id]);
    }

    public static function setPublished(int $id, bool $published): void
    {
        $st = Database::connection()->prepare('UPDATE elections SET results_published = ? WHERE election_id = ?');
        $st->execute([$published ? 1 : 0, $id]);
    }

    // ---------------------------------------------------------- DELETE
    public static function delete(int $id): void
    {
        // Candidates are removed by ON DELETE CASCADE. Elections with votes are blocked by
        // the controller AND by the RESTRICT foreign key on votes.
        $st = Database::connection()->prepare('DELETE FROM elections WHERE election_id = ?');
        $st->execute([$id]);
    }
}
