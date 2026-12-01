<?php
/**
 * File: views/voter/results.php
 * Purpose: published results. Data: $published, $election (or null), $summary (or null).
 */
?>
<h1>Published results</h1>

<section class="card">
<?php if (!$published): ?>
    <p class="muted">No results have been published yet.</p>
<?php else: ?>
    <ul class="plain-list">
        <?php foreach ($published as $p): ?>
            <li class="list-row">
                <a href="<?= e(url('voter/results.php?id=' . (int) $p['election_id'])) ?>"><strong><?= e($p['title']) ?></strong></a>
                <span class="muted small"><?= e((int) $p['vote_count']) ?> votes</span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</section>

<?php if ($election && $summary): ?>
    <?php require VIEW_PATH . '/partials/results.php'; ?>
<?php endif; ?>
