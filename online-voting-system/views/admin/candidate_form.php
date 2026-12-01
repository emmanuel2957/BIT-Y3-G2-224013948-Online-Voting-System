<?php
/**
 * File: views/admin/candidate_form.php
 * Purpose: add / edit candidate form. Data: $candidate (null when adding), $input, $errors, $elections.
 */
$isEdit = $candidate !== null;
$action = $isEdit ? 'admin/candidate_form.php?id=' . (int) $candidate['candidate_id'] : 'admin/candidate_form.php';
$electionTitle = '';
foreach ($elections as $el) {
    if ((int) $el['election_id'] === (int) $input['election_id']) {
        $electionTitle = $el['title'];
    }
}
?>
<div class="page-head">
    <h1><?= $isEdit ? 'Edit candidate' : 'Add candidate' ?></h1>
    <a class="btn btn-outline" href="<?= e(url('admin/candidates.php' . ($input['election_id'] ? '?election_id=' . (int) $input['election_id'] : ''))) ?>">&larr; Back to candidates</a>
</div>

<section class="card form-card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error" role="alert"><span><?= e($errors['general']) ?></span></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url($action)) ?>" id="candidateForm" data-validate novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <?php if ($isEdit): ?>
                <label>Election</label>
                <input type="text" value="<?= e($electionTitle) ?>" disabled>
                <small class="hint">A candidate cannot be moved to another election.</small>
            <?php else: ?>
                <label for="election_id">Election</label>
                <select id="election_id" name="election_id" required>
                    <option value="">-- Choose an election --</option>
                    <?php foreach ($elections as $el):
                        if (Election::isFinished($el)) { continue; } ?>
                        <option value="<?= e((int) $el['election_id']) ?>"<?= (int) $input['election_id'] === (int) $el['election_id'] ? ' selected' : '' ?>><?= e($el['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'election_id') ?>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($input['full_name']) ?>" required minlength="2" maxlength="100">
            <?= field_error($errors, 'full_name') ?>
        </div>
        <div class="form-group">
            <label for="position">Position contested</label>
            <input type="text" id="position" name="position" value="<?= e($input['position']) ?>" required minlength="2" maxlength="100">
            <?= field_error($errors, 'position') ?>
        </div>
        <div class="form-group">
            <label for="manifesto">Manifesto</label>
            <textarea id="manifesto" name="manifesto" rows="6" maxlength="3000"><?= e($input['manifesto']) ?></textarea>
            <small class="hint">Maximum 3000 characters.</small>
            <?= field_error($errors, 'manifesto') ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Add candidate' ?></button>
            <a class="btn btn-outline" href="<?= e(url('admin/candidates.php')) ?>">Cancel</a>
        </div>
    </form>
</section>
