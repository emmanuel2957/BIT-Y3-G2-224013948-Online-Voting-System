<?php
/**
 * File: views/admin/results.php
 * Purpose: admin results page. Data: $elections, $election, $finished, $summary.
 * Counts are shown only after the election has ended/closed (no premature results).
 */
?>
<h1>Election results</h1>

<section class="card">
    <form method="get" action="<?= e(url('admin/results.php')) ?>" class="filter-form">
        <label for="id">Election</label>
        <select id="id" name="id" data-autosubmit>
            <option value="">-- Choose an election --</option>
            <?php foreach ($elections as $el): ?>
                <option value="<?= e((int) $el['election_id']) ?>"<?= $election && (int) $election['election_id'] === (int) $el['election_id'] ? ' selected' : '' ?>><?= e($el['title']) ?> (<?= e(Election::stateLabel(Election::state($el))) ?>)</option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Show</button>
    </form>
</section>

<?php if ($election && !$finished): ?>
    <div class="alert alert-info"><span>Results for "<?= e($election['title']) ?>" are not available yet. They appear after the election has ended or been closed.</span></div>
<?php elseif ($election && $finished): ?>
    <?php require VIEW_PATH . '/partials/results.php'; ?>
    <section class="card">
        <p>
            Publication status:
            <?= $election['results_published'] ? '<span class="badge badge-published">Published to voters</span>' : '<span class="badge badge-draft">Not published</span>' ?>
        </p>
        <form method="post" action="<?= e(url('admin/election_status.php')) ?>" class="inline-form"
              data-confirm="<?= $election['results_published'] ? 'Hide these results from voters?' : 'Publish these results to all voters?' ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="election_id" value="<?= e((int) $election['election_id']) ?>">
            <input type="hidden" name="action" value="<?= $election['results_published'] ? 'unpublish' : 'publish' ?>">
            <button type="submit" class="btn btn-primary"><?= $election['results_published'] ? 'Hide results' : 'Publish results' ?></button>
        </form>
    </section>
<?php endif; ?>
