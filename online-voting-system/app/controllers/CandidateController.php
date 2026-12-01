<?php
/**
 * File: app/controllers/CandidateController.php
 * Purpose: ADMIN candidate CRUD.
 * Used by: public/admin/candidates.php, candidate_form.php, candidate_delete.php.
 *
 * Fairness rule: candidates cannot be added, edited or deleted once the election has
 * finished or any vote has been cast.
 */
class CandidateController
{
    /** READ (list, optional filter by election). */
    public static function index(): array
    {
        $electionId = request_id('election_id');
        return [
            'pageTitle'  => 'Manage Candidates',
            'candidates' => Candidate::all($electionId),
            'elections'  => Election::all(),
            'filterId'   => $electionId,
        ];
    }

    /** CREATE (no ?id) and UPDATE (?id=...). */
    public static function form(): array
    {
        $candidate = null;
        if (isset($_GET['id'])) {
            $candidate = Candidate::find((int) request_id('id'));
            if (!$candidate) {
                abort(404, 'That candidate could not be found.');
            }
        }

        // Election the candidate belongs to / will belong to.
        $electionId = $candidate
            ? (int) $candidate['election_id']
            : (request_id('election_id', is_post() ? 'POST' : 'GET') ?? 0);

        $input = [
            'election_id' => $electionId,
            'full_name'   => $candidate['full_name'] ?? '',
            'position'    => $candidate['position'] ?? '',
            'manifesto'   => $candidate['manifesto'] ?? '',
        ];
        $errors = [];

        if (is_post()) {
            csrf_verify();
            $input['full_name'] = clean($_POST['full_name'] ?? '');
            $input['position']  = clean($_POST['position'] ?? '');
            $input['manifesto'] = clean($_POST['manifesto'] ?? '');

            $election = $electionId > 0 ? Election::find($electionId) : null;
            if (!$election) {
                $errors['election_id'] = 'Please choose a valid election.';
            } else {
                $lock = self::lockReason($election);
                if ($lock !== '') {
                    $errors['general'] = $lock;
                }
            }

            if (str_len($input['full_name']) < 2 || str_len($input['full_name']) > 100) {
                $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
            }
            if (str_len($input['position']) < 2 || str_len($input['position']) > 100) {
                $errors['position'] = 'Position must be between 2 and 100 characters.';
            }
            if (str_len($input['manifesto']) > 3000) {
                $errors['manifesto'] = 'Manifesto must be at most 3000 characters.';
            }

            if (!$errors) {
                try {
                    if ($candidate === null) {
                        Candidate::create($electionId, $input['full_name'], $input['position'], $input['manifesto']);
                        flash_set('success', 'Candidate added successfully.');
                    } else {
                        Candidate::update((int) $candidate['candidate_id'], $input['full_name'],
                                          $input['position'], $input['manifesto']);
                        flash_set('success', 'Candidate updated successfully.');
                    }
                    redirect('admin/candidates.php?election_id=' . $electionId);
                } catch (PDOException $e) {
                    error_log('Candidate save failed: ' . $e->getMessage());
                    $errors['general'] = 'The candidate could not be saved. Please try again.';
                }
            }
        }

        return [
            'pageTitle'  => $candidate ? 'Edit Candidate' : 'Add Candidate',
            'candidate'  => $candidate,
            'input'      => $input,
            'errors'     => $errors,
            'elections'  => Election::all(),
        ];
    }

    /** DELETE (POST only). */
    public static function delete(): void
    {
        if (!is_post()) {
            abort(405, 'Deleting requires a POST request.');
        }
        csrf_verify();
        $candidate = Candidate::find((int) request_id('candidate_id', 'POST'));
        if (!$candidate) {
            abort(404, 'That candidate could not be found.');
        }
        $electionId = (int) $candidate['election_id'];
        $election   = Election::find($electionId);

        $lock = $election ? self::lockReason($election) : '';
        if ($lock !== '') {
            flash_set('error', $lock);
            redirect('admin/candidates.php?election_id=' . $electionId);
        }
        try {
            Candidate::delete((int) $candidate['candidate_id']);
            flash_set('success', 'Candidate "' . $candidate['full_name'] . '" was deleted.');
        } catch (PDOException $e) {
            error_log('Candidate delete failed: ' . $e->getMessage());
            flash_set('error', 'The candidate could not be deleted.');
        }
        redirect('admin/candidates.php?election_id=' . $electionId);
    }

    /** Returns a message when candidate changes are not allowed for this election, else ''. */
    public static function lockReason(array $election): string
    {
        if (Election::isFinished($election)) {
            return 'This election has finished, so its candidates can no longer be changed.';
        }
        if (Election::voteCount((int) $election['election_id']) > 0) {
            return 'Voting has already started for this election, so its candidates are locked.';
        }
        return '';
    }
}
