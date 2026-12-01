<?php
/**
 * File: views/admin/candidates.php
 * Purpose: list candidates (READ) with edit/delete. Data: $candidates, $elections, $filterId.
 */
?>
<div class="page-head">
    <h1>Manage candidates</h1>
    <a class="btn btn-primary" href="<?= e(url('admin/candidate_form.php' . ($filterId ? '?election_id=' . (int) $filterId : ''))) ?>">+ Add candidate</a>
</div>

<section class="card">
    <form method="get" action="<?= e(url('admin/candidates.php')) ?>" class="filter-form">
        <label for="election_id">Filter by election</label>
        <select id="election_id" name="election_id" data-autosubmit>
            <option value="">All elections</option>
            <?php foreach ($elections as $el): ?>
                <option value="<?= e((int) $el['election_id']) ?>"<?= $filterId === (int) $el['election_id'] ? ' selected' : '' ?>><?= e($el['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    </form>

<?php if (!$candidates): ?>
    <p class="muted">No candidates found.</p>
<?php else: ?>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Name</th><th>Position</th><th>Election</th><th>Manifesto</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($candidates as $c): ?>
            <tr>
                <td data-label="Name"><?= e($c['full_name']) ?></td>
                <td data-label="Position"><?= e($c['position']) ?></td>
                <td data-label="Election"><?= e($c['election_title']) ?></td>
                <td data-label="Manifesto" class="truncate"><?= e(mb_strimwidth((string) $c['manifesto'], 0, 80, '...', 'UTF-8')) ?></td>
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
