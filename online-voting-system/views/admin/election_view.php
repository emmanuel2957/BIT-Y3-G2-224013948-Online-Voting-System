<?php
/**
 * File: views/admin/election_view.php
 * Purpose: election details, candidate list and status actions.
 * Data: $election, $state, $candidates, $voteCount.
 */
$id = (int) $election['election_id'];

/** Small POST form for one status action (activate, close, ...). */
$statusForm = function (string $action, string $label, string $class, string $confirm = '') use ($id) {
    $attr = $confirm !== '' ? ' data-confirm="' . e($confirm) . '"' : '';
    echo '<form method="post" action="' . e(url('admin/election_status.php')) . '" class="inline-form"' . $attr . '>'
       . csrf_field()
       . '<input type="hidden" name="election_id" value="' . e($id) . '">'
       . '<input type="hidden" name="action" value="' . e($action) . '">'
       . '<button type="submit" class="btn ' . e($class) . '">' . e($label) . '</button></form>';
};
$finished = in_array($state, ['closed', 'ended'], true);
?>
<div class="page-head">
    <h1><?= e($election['title']) ?></h1>
    <a class="btn btn-outline" href="<?= e(url('admin/elections.php')) ?>">&larr; Back to elections</a>
</div>

<section class="card">
    <div class="detail-grid">
        <div><span class="muted">State</span><br><?= state_badge($state) ?><?= $election['results_published'] ? ' <span class="badge badge-published">Results published</span>' : '' ?></div>
        <div><span class="muted">Starts</span><br><?= e(format_dt($election['start_time'])) ?></div>
        <div><span class="muted">Ends</span><br><?= e(format_dt($election['end_time'])) ?></div>
        <div><span class="muted">Votes cast</span><br><strong><?= e($voteCount) ?></strong></div>
    </div>
    <?php if (trim((string) $election['description']) !== ''): ?>
        <p class="prose-text"><?= e($election['description']) ?></p>
    <?php endif; ?>

    <div class="button-row">
        <?php
        if ($election['status'] === 'draft') {
            $statusForm('activate', 'Activate election', 'btn-primary', 'Activate this election? Voters will be able to vote between the start and end times.');
        }
        if ($election['status'] === 'active') {
            $statusForm('close', 'Close election', 'btn-danger', 'Close this election now? No more votes can be cast.');
            if ($voteCount === 0) {
                $statusForm('draft', 'Revert to draft', 'btn-outline');
            }
        }
        if ($election['status'] === 'closed' && !$election['results_published']) {
            $statusForm('reopen', 'Reopen election', 'btn-outline');
        }
        if ($finished && !$election['results_published']) {
            $statusForm('publish', 'Publish results', 'btn-primary', 'Publish the results? All voters will be able to see them.');
        }
        if ($election['results_published']) {
            $statusForm('unpublish', 'Hide results', 'btn-outline');
        }
        if ($finished) {
            echo '<a class="btn btn-outline" href="' . e(url('admin/results.php?id=' . $id)) . '">View results</a>';
        }
        ?>
        <a class="btn btn-outline" href="<?= e(url('admin/election_form.php?id=' . $id)) ?>">Edit</a>
        <?php if ($voteCount === 0): ?>
            <form method="post" action="<?= e(url('admin/election_delete.php')) ?>" class="inline-form"
                  data-confirm="Delete this election and all its candidates? This cannot be undone.">
                <?= csrf_field() ?>
                <input type="hidden" name="election_id" value="<?= e($id) ?>">
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<section class="card">
    <div class="card-head">
        <h2>Candidates (<?= e(count($candidates)) ?>)</h2>
        <a class="btn btn-primary btn-sm" href="<?= e(url('admin/candidate_form.php?election_id=' . $id)) ?>">+ Add candidate</a>
    </div>
    <?php if (!$candidates): ?>
        <p class="muted">No candidates yet. At least two are needed to activate the election.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Position</th><th>Manifesto</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($candidates as $c): ?>
                <tr>
                    <td data-label="Name"><?= e($c['full_name']) ?></td>
                    <td data-label="Position"><?= e($c['position']) ?></td>
                    <td data-label="Manifesto" class="truncate"><?= e(mb_strimwidth((string) $c['manifesto'], 0, 90, '...', 'UTF-8')) ?></td>
                    <td data-label="Actions" class="actions">
                        <a class="btn btn-outline btn-sm" href="<?= e(url('admin/candidate_form.php?id=' . (int) $c['candidate_id'])) ?>">Edit</a>
                        <form method="post" action="<?= e(url('admin/candidate_delete.php')) ?>" class="inline-form" data-confirm="Delete this candidate?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="candidate_id" value="<?= e((int) $c['candidate_id']) ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</section>
