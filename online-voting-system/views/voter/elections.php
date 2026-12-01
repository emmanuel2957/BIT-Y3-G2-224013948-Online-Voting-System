<?php
/**
 * File: views/voter/elections.php
 * Purpose: all non-draft elections for the voter. Data: $elections (with has_voted).
 */
?>
<h1>Available elections</h1>

<?php if (!$elections): ?>
    <div class="card"><p class="muted">There are no elections available yet. Please check back later.</p></div>
<?php else: ?>
<section class="grid grid-2">
    <?php foreach ($elections as $el):
        $state = Election::state($el); $id = (int) $el['election_id']; ?>
        <article class="card election-card">
            <div class="card-head">
                <h2><?= e($el['title']) ?></h2>
                <?= state_badge($state) ?>
            </div>
            <?php if (trim((string) $el['description']) !== ''): ?>
                <p><?= e($el['description']) ?></p>
            <?php endif; ?>
            <p class="muted small">
                <?= e(format_dt($el['start_time'])) ?> &ndash; <?= e(format_dt($el['end_time'])) ?><br>
                <?= e((int) $el['candidate_count']) ?> candidate(s)
            </p>
            <div class="button-row">
                <?php if ($el['has_voted']): ?>
                    <span class="badge badge-voted">You have voted</span>
                <?php elseif ($state === 'open'): ?>
                    <a class="btn btn-primary" href="<?= e(url('voter/election.php?id=' . $id)) ?>">View candidates &amp; vote</a>
                <?php else: ?>
                    <a class="btn btn-outline" href="<?= e(url('voter/election.php?id=' . $id)) ?>">View details</a>
                <?php endif; ?>
                <?php if ($el['results_published']): ?>
                    <a class="btn btn-outline" href="<?= e(url('voter/results.php?id=' . $id)) ?>">Results</a>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
