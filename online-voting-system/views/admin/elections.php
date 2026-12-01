<?php
/**
 * File: views/admin/elections.php
 * Purpose: list of all elections (READ) with edit/delete actions. Data: $elections.
 */
?>
<div class="page-head">
    <h1>Manage elections</h1>
    <a class="btn btn-primary" href="<?= e(url('admin/election_form.php')) ?>">+ Create election</a>
</div>

<section class="card">
<?php if (!$elections): ?>
    <p class="muted">No elections yet. Create the first one.</p>
<?php else: ?>
    <div class="table-wrap">
    <table class="table">
        <thead>
            <tr><th>Title</th><th>Start</th><th>End</th><th>State</th><th class="num">Candidates</th><th class="num">Votes</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($elections as $el): $id = (int) $el['election_id']; ?>
            <tr>
                <td data-label="Title"><a href="<?= e(url('admin/election_view.php?id=' . $id)) ?>"><?= e($el['title']) ?></a></td>
                <td data-label="Start"><?= e(format_dt($el['start_time'])) ?></td>
                <td data-label="End"><?= e(format_dt($el['end_time'])) ?></td>
                <td data-label="State"><?= state_badge(Election::state($el)) ?><?= $el['results_published'] ? ' <span class="badge badge-published">Published</span>' : '' ?></td>
                <td data-label="Candidates" class="num"><?= e((int) $el['candidate_count']) ?></td>
                <td data-label="Votes" class="num"><?= e((int) $el['vote_count']) ?></td>
                <td data-label="Actions" class="actions">
                    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/election_view.php?id=' . $id)) ?>">View</a>
                    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/election_form.php?id=' . $id)) ?>">Edit</a>
                    <?php if ((int) $el['vote_count'] === 0): ?>
                    <form method="post" action="<?= e(url('admin/election_delete.php')) ?>" class="inline-form"
                          data-confirm="Delete this election and all its candidates? This cannot be undone.">
                        <?= csrf_field() ?>
                        <input type="hidden" name="election_id" value="<?= e($id) ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                    <?php else: ?>
                        <span class="muted small" title="Elections with votes cannot be deleted">Has votes</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
</section>
