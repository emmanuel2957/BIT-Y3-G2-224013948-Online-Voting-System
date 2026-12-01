<?php
/**
 * File: app/controllers/VoteController.php
 * Purpose: everything a VOTER does (dashboard, elections, voting, history, published results)
 *          plus the ADMIN results page (all vote counting lives here).
 * Used by: public/voter/*.php and public/admin/results.php.
 */
class VoteController
{
    // ------------------------------------------------------------ VOTER
    public static function dashboard(): array
    {
        $elections = Election::forVoter(auth_id());
        $open = $pending = $voted = 0;
        foreach ($elections as $e) {
            $isOpen = Election::state($e) === 'open';
            $open   += $isOpen ? 1 : 0;
            $voted  += $e['has_voted'] ? 1 : 0;
            $pending += ($isOpen && !$e['has_voted']) ? 1 : 0;
        }
        return [
            'pageTitle' => 'Voter Dashboard',
            'elections' => array_slice($elections, 0, 5),
            'open'      => $open,
            'pending'   => $pending,
            'voted'     => $voted,
        ];
    }

    public static function elections(): array
    {
        return ['pageTitle' => 'Available Elections', 'elections' => Election::forVoter(auth_id())];
    }

    /** Election details + candidate list (+ voting form when allowed). */
    public static function details(): array
    {
        $election = self::requireVisibleElection(request_id('id'));
        $id       = (int) $election['election_id'];
        $state    = Election::state($election);
        $hasVoted = Vote::hasVoted($id, auth_id());

        $search = clean($_GET['search'] ?? '');
        if (str_len($search) > 100) {
            $search = mb_substr($search, 0, 100, 'UTF-8');
        }

        return [
            'pageTitle'  => $election['title'],
            'election'   => $election,
            'state'      => $state,
            'hasVoted'   => $hasVoted,
            'canVote'    => ($state === 'open' && !$hasVoted),
            'candidates' => Candidate::forElection($id, $search),
            'search'     => $search,
        ];
    }

    /** POST: cast the vote. Every rule is checked again on the server. */
    public static function cast(): void
    {
        if (!is_post()) {
            abort(405, 'Voting requires a POST request.');
        }
        csrf_verify();

        $electionId  = request_id('election_id', 'POST');
        $candidateId = request_id('candidate_id', 'POST');

        if ($electionId === null) {
            abort(404, 'That election could not be found.');
        }
        if ($candidateId === null) {
            flash_set('error', 'Please select a candidate before voting.');
            redirect('voter/election.php?id=' . $electionId);
        }

        $result = Vote::cast($electionId, $candidateId, auth_id());
        if ($result['ok']) {
            flash_set('success', 'Your vote was recorded successfully.');
            redirect('voter/confirmation.php?election_id=' . $electionId);
        }
        flash_set('error', $result['message']);
        redirect('voter/election.php?id=' . $electionId);
    }

    /** Confirmation page shown after voting (never shows the chosen candidate). */
    public static function confirmation(): array
    {
        $election = self::requireVisibleElection(request_id('election_id'));
        $receipt  = Vote::receipt((int) $election['election_id'], auth_id());
        if (!$receipt) {
            flash_set('info', 'You have not voted in this election yet.');
            redirect('voter/election.php?id=' . (int) $election['election_id']);
        }
        return ['pageTitle' => 'Vote Confirmation', 'election' => $election, 'receipt' => $receipt];
    }

    public static function history(): array
    {
        return ['pageTitle' => 'My Voting History', 'history' => Vote::historyFor(auth_id())];
    }

    /** Published results for voters. */
    public static function voterResults(): array
    {
        $published = Election::published();
        $election  = null;
        $summary   = null;

        $id = request_id('id');
        if ($id !== null) {
            $election = Election::find($id);
            if (!$election || !$election['results_published']) {
                abort(403, 'The results for this election have not been published.');
            }
            $summary = Vote::summarize(Vote::countsForElection($id));
        }
        return [
            'pageTitle' => 'Published Results',
            'published' => $published,
            'election'  => $election,
            'summary'   => $summary,
        ];
    }

    // ------------------------------------------------------------ ADMIN
    /** Admin results page. Counts are only shown after voting has finished. */
    public static function adminResults(): array
    {
        $elections = Election::all();
        $election  = null;
        $summary   = null;
        $finished  = false;

        $id = request_id('id');
        if ($id !== null) {
            $election = Election::find($id);
            if (!$election) {
                abort(404, 'That election could not be found.');
            }
            $finished = Election::isFinished($election);
            if ($finished) {
                $summary = Vote::summarize(Vote::countsForElection($id));
            }
        }
        return [
            'pageTitle' => 'Election Results',
            'elections' => $elections,
            'election'  => $election,
            'finished'  => $finished,
            'summary'   => $summary,
        ];
    }

    // ----------------------------------------------------------- shared
    /** A voter may only open elections that are not drafts. */
    private static function requireVisibleElection(?int $id): array
    {
        $election = $id !== null ? Election::find($id) : null;
        if (!$election || $election['status'] === 'draft') {
            abort(404, 'That election could not be found.');
        }
        return $election;
    }
}
