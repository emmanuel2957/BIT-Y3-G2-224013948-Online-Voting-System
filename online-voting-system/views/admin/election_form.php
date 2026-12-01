<?php
/**
 * File: views/admin/election_form.php
 * Purpose: create / edit election form. Data: $election (null when creating), $input, $errors.
 */
$isEdit = $election !== null;
$action = $isEdit ? 'admin/election_form.php?id=' . (int) $election['election_id'] : 'admin/election_form.php';
?>
<div class="page-head">
    <h1><?= $isEdit ? 'Edit election' : 'Create election' ?></h1>
    <a class="btn btn-outline" href="<?= e(url('admin/elections.php')) ?>">&larr; Back to elections</a>
</div>

<section class="card form-card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error" role="alert"><span><?= e($errors['general']) ?></span></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url($action)) ?>" id="electionForm" data-validate novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="title">Election title</label>
            <input type="text" id="title" name="title" value="<?= e($input['title']) ?>" required minlength="3" maxlength="150">
            <?= field_error($errors, 'title') ?>
        </div>
        <div class="form-group">
            <label for="description">Description <span class="muted">(optional)</span></label>
            <textarea id="description" name="description" rows="3" maxlength="1000"><?= e($input['description']) ?></textarea>
            <?= field_error($errors, 'description') ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="start_time">Start date and time</label>
                <input type="datetime-local" id="start_time" name="start_time" value="<?= e($input['start_time']) ?>" required>
                <?= field_error($errors, 'start_time') ?>
            </div>
            <div class="form-group">
                <label for="end_time">End date and time</label>
                <input type="datetime-local" id="end_time" name="end_time" value="<?= e($input['end_time']) ?>" required data-after="start_time">
                <?= field_error($errors, 'end_time') ?>
            </div>
        </div>
        <p class="hint">New elections start as a <strong>draft</strong>. Add candidates, then activate the election.</p>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create election' ?></button>
            <a class="btn btn-outline" href="<?= e(url('admin/elections.php')) ?>">Cancel</a>
        </div>
    </form>
</section>
