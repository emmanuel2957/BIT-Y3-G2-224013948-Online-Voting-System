<?php
/**
 * File: views/admin/activity.php
 * Purpose: monitor voting activity. Data: $turnout, $activity.
 * Ballot secrecy: this page never shows which candidate a voter chose.
 */
?>
<h1>Voting activity</h1>
<div class="alert alert-info"><span>Ballot secrecy: this report shows <strong>who voted and when</strong>, never <strong>whom</strong> they voted for.</span></div>

<section class="card">
    <h2>Turnout per election</h2>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Election</th><th>State</th><th class="num">Votes cast</th><th class="num">Registered voters</th><th class="num">Turnout</th></tr></thead>
        <tbody>
        <?php foreach ($turnout as $t):
            $pct = $t['total_voters'] > 0 ? round($t['votes_cast'] / $t['total_voters'] * 100, 1) : 0; ?>
            <tr>
                <td data-label="Election"><?= e($t['title']) ?></td>
                <td data-label="State"><?= state_badge(Election::state($t)) ?></td>
                <td data-label="Votes cast" class="num"><?= e((int) $t['votes_cast']) ?></td>
                <td data-label="Registered voters" class="num"><?= e((int) $t['total_voters']) ?></td>
                <td data-label="Turnout" class="num"><?= e($pct) ?>%</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>

<section class="card">
    <h2>Recent votes (latest 100)</h2>
    <?php if (!$activity): ?>
        <p class="muted">No votes have been cast yet.</p>
    <?php else: ?>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Time</th><th>Voter</th><th>Email</th><th>Election</th></tr></thead>
        <tbody>
        <?php foreach ($activity as $a): ?>
            <tr>
                <td data-label="Time"><?= e(format_dt($a['voted_at'])) ?></td>
                <td data-label="Voter"><?= e($a['username']) ?></td>
                <td data-label="Email"><?= e($a['email']) ?></td>
                <td data-label="Election"><?= e($a['election_title']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</section>
