<?php
/**
 * File: views/voter/dashboard.php
 * Purpose: voter dashboard. Data: $elections (latest 5), $open, $pending, $voted.
 */
?>
<h1>Welcome, <?= e(auth_user()['username']) ?></h1>

<section class="grid grid-3">
    <div class="card stat-card"><p class="stat-value"><?= e($open) ?></p><p class="stat-label">Elections open now</p></div>
    <div class="card stat-card"><p class="stat-value"><?= e($pending) ?></p><p class="stat-label">Waiting for your vote</p></div>
    <div class="card stat-card"><p class="stat-value"><?= e($voted) ?></p><p class="stat-label">Votes you have cast</p></div>
</section>

<section class="card">
    <div class="card-head">
        <h2>Latest elections</h2>
        <a href="<?= e(url('voter/elections.php')) ?>">View all</a>
    </div>
    <?php if (!$elections): ?>
        <p class="muted">There are no elections available yet.</p>
    <?php else: ?>
        <ul class="plain-list">
        <?php foreach ($elections as $el): $state = Election::state($el); ?>
            <li class="list-row">
                <span>
                    <a href="<?= e(url('voter/election.php?id=' . (int) $el['election_id'])) ?>"><strong><?= e($el['title']) ?></strong></a>
                    <?= state_badge($state) ?>
                    <?= $el['has_voted'] ? '<span class="badge badge-voted">Voted</span>' : '' ?>
                </span>
                <span class="muted small">Ends <?= e(format_dt($el['end_time'])) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
