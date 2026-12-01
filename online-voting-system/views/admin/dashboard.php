<?php
/**
 * File: views/admin/dashboard.php
 * Purpose: admin dashboard. Data: $stats (SQL aggregates), $turnout, $activity.
 */
$cards = [
    ['Registered voters',  $stats['total_voters']],
    ['Total elections',    $stats['total_elections']],
    ['Active elections',   $stats['active_elections']],
    ['Completed elections', $stats['completed_elections']],
    ['Total candidates',   $stats['total_candidates']],
    ['Votes cast',         $stats['total_votes']],
];
?>
<h1>Administrator dashboard</h1>

<section class="grid grid-stats">
    <?php foreach ($cards as [$label, $value]): ?>
        <div class="card stat-card">
            <p class="stat-value"><?= e((int) $value) ?></p>
            <p class="stat-label"><?= e($label) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<section class="card">
    <div class="card-head">
        <h2>Turnout per election</h2>
        <a class="btn btn-primary btn-sm" href="<?= e(url('admin/election_form.php')) ?>">+ New election</a>
    </div>
    <?php if (!$turnout): ?>
        <p class="muted">No elections yet.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Election</th><th>Status</th><th class="num">Votes</th><th>Turnout</th></tr></thead>
            <tbody>
            <?php foreach ($turnout as $t):
                $pct = $t['total_voters'] > 0 ? round($t['votes_cast'] / $t['total_voters'] * 100) : 0; ?>
                <tr>
                    <td><a href="<?= e(url('admin/election_view.php?id=' . (int) $t['election_id'])) ?>"><?= e($t['title']) ?></a></td>
                    <td><?= state_badge(Election::state($t)) ?></td>
                    <td class="num"><?= e((int) $t['votes_cast']) ?> / <?= e((int) $t['total_voters']) ?></td>
                    <td><div class="bar"><div class="bar-fill" style="width: <?= e($pct) ?>%"></div></div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card-head">
        <h2>Latest voting activity</h2>
        <a href="<?= e(url('admin/activity.php')) ?>">View all</a>
    </div>
    <?php if (!$activity): ?>
        <p class="muted">No votes have been cast yet.</p>
    <?php else: ?>
        <ul class="plain-list">
        <?php foreach ($activity as $a): ?>
            <li><strong><?= e($a['username']) ?></strong> voted in <?= e($a['election_title']) ?> <span class="muted">&middot; <?= e(format_dt($a['voted_at'])) ?></span></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
