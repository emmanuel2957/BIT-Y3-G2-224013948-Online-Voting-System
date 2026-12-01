<?php
/**
 * File: app/controllers/ElectionController.php
 * Purpose: ADMIN election CRUD and status management.
 * Used by: public/admin/elections.php, election_form.php, election_view.php,
 *          election_delete.php, election_status.php.
 */
class ElectionController
{
    /** READ (list). */
    public static function index(): array
    {
        return ['pageTitle' => 'Manage Elections', 'elections' => Election::all()];
    }

    /** READ (one election with its candidates and available actions). */
    public static function show(): array
    {
        $election = self::requireElection(request_id('id'));
        $state = Election::state($election);

        return [
            'pageTitle'  => $election['title'],
            'election'   => $election,
            'state'      => $state,
            'candidates' => Candidate::forElection((int) $election['election_id']),
            'voteCount'  => Election::voteCount((int) $election['election_id']),
        ];
    }

    /** CREATE (no ?id) and UPDATE (?id=...) in one form handler. */
    public static function form(): array
    {
        $id = request_id('id');
        $election = null;
        if (isset($_GET['id'])) {
            $election = self::requireElection($id);
        }

        $input = [
            'title'       => $election['title'] ?? '',
            'description' => $election['description'] ?? '',
            'start_time'  => dt_input($election['start_time'] ?? null),
            'end_time'    => dt_input($election['end_time'] ?? null),
        ];
        $errors = [];

        if (is_post()) {
            csrf_verify();
            $input = [
                'title'       => clean($_POST['title'] ?? ''),
                'description' => clean($_POST['description'] ?? ''),
                'start_time'  => clean($_POST['start_time'] ?? ''),
                'end_time'    => clean($_POST['end_time'] ?? ''),
            ];

            if (str_len($input['title']) < 3 || str_len($input['title']) > 150) {
                $errors['title'] = 'Title must be between 3 and 150 characters.';
            }
            if (str_len($input['description']) > 1000) {
                $errors['description'] = 'Description must be at most 1000 characters.';
            }

            $start = parse_datetime_local($input['start_time']);
            $end   = parse_datetime_local($input['end_time']);
            if ($start === null) {
                $errors['start_time'] = 'Please enter a valid start date and time.';
            }
            if ($end === null) {
                $errors['end_time'] = 'Please enter a valid end date and time.';
            }
            if ($start && $end) {
                if ($end <= $start) {
                    $errors['end_time'] = 'The end time must be after the start time.';
                } elseif ($election === null && $end <= new DateTime()) {
                    $errors['end_time'] = 'The end time must be in the future.';
                }
            }

            if (!$errors) {
                $startSql = $start->format('Y-m-d H:i:s');
                $endSql   = $end->format('Y-m-d H:i:s');
                try {
                    if ($election === null) {
                        $newId = Election::create($input['title'], $input['description'], $startSql, $endSql);
                        flash_set('success', 'Election created as a draft. Add candidates, then activate it.');
                        redirect('admin/election_view.php?id=' . $newId);
                    } else {
                        Election::update((int) $election['election_id'], $input['title'],
                                         $input['description'], $startSql, $endSql);
                        flash_set('success', 'Election updated successfully.');
                        redirect('admin/election_view.php?id=' . (int) $election['election_id']);
                    }
                } catch (PDOException $e) {
                    error_log('Election save failed: ' . $e->getMessage());
                    $errors['general'] = 'The election could not be saved. Please try again.';
                }
            }
        }

        return [
            'pageTitle' => $election ? 'Edit Election' : 'Create Election',
            'election'  => $election,
            'input'     => $input,
            'errors'    => $errors,
        ];
    }

    /** DELETE (POST only). Elections that already have votes can never be deleted. */
    public static function delete(): void
    {
        if (!is_post()) {
            abort(405, 'Deleting requires a POST request.');
        }
        csrf_verify();
        $election = self::requireElection(request_id('election_id', 'POST'));
        $id = (int) $election['election_id'];

        if (Election::voteCount($id) > 0) {
            flash_set('error', 'This election already has votes and cannot be deleted. Close it instead.');
            redirect('admin/election_view.php?id=' . $id);
        }
        try {
            Election::delete($id);
            flash_set('success', 'Election "' . $election['title'] . '" was deleted.');
        } catch (PDOException $e) {
            error_log('Election delete failed: ' . $e->getMessage());
            flash_set('error', 'The election could not be deleted.');
        }
        redirect('admin/elections.php');
    }

    /** Status management (POST only): activate, close, reopen, revert to draft, publish, unpublish. */
    public static function changeStatus(): void
    {
        if (!is_post()) {
            abort(405, 'Changing status requires a POST request.');
        }
        csrf_verify();
        $election = self::requireElection(request_id('election_id', 'POST'));
        $id     = (int) $election['election_id'];
        $action = clean($_POST['action'] ?? '');
        $now    = Election::now();
        $votes  = Election::voteCount($id);

        switch ($action) {
            case 'activate':
                if ($election['status'] !== 'draft') {
                    flash_set('error', 'Only draft elections can be activated.');
                } elseif (Election::candidateCount($id) < 2) {
                    flash_set('error', 'Add at least two candidates before activating the election.');
                } elseif ($election['end_time'] <= $now) {
                    flash_set('error', 'The end time has already passed. Edit the dates first.');
                } else {
                    Election::setStatus($id, 'active');
                    flash_set('success', 'Election activated. Voters can vote between the start and end times.');
                }
                break;

            case 'close':
                if ($election['status'] !== 'active') {
                    flash_set('error', 'Only active elections can be closed.');
                } else {
                    Election::setStatus($id, 'closed');
                    flash_set('success', 'Election closed. No more votes can be cast.');
                }
                break;

            case 'reopen':
                if ($election['status'] !== 'closed' || $election['results_published']) {
                    flash_set('error', 'Only closed elections with unpublished results can be reopened.');
                } elseif ($election['end_time'] <= $now) {
                    flash_set('error', 'The end time has passed. Edit the end time before reopening.');
                } else {
                    Election::setStatus($id, 'active');
                    flash_set('success', 'Election reopened.');
                }
                break;

            case 'draft':
                if ($election['status'] !== 'active' || $votes > 0) {
                    flash_set('error', 'Only active elections without votes can be reverted to draft.');
                } else {
                    Election::setStatus($id, 'draft');
                    flash_set('success', 'Election reverted to draft.');
                }
                break;

            case 'publish':
                if (!Election::isFinished($election)) {
                    flash_set('error', 'Results can only be published after the election has ended or been closed.');
                } else {
                    Election::setPublished($id, true);
                    flash_set('success', 'Results published. Voters can now see them.');
                }
                break;

            case 'unpublish':
                Election::setPublished($id, false);
                flash_set('success', 'Results are hidden from voters again.');
                break;

            default:
                flash_set('error', 'Unknown action.');
        }
        redirect('admin/election_view.php?id=' . $id);
    }

    /** Load an election or stop with 404. */
    private static function requireElection(?int $id): array
    {
        $election = $id !== null ? Election::find($id) : null;
        if (!$election) {
            abort(404, 'That election could not be found.');
        }
        return $election;
    }
}
