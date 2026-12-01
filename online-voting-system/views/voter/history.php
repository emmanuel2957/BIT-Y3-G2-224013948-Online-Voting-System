<?php
/**
 * File: views/voter/history.php
 * Purpose: the voter's own voting history. Data: $history. No candidate column (ballot secrecy).
 */
?>
<h1>My voting history</h1>
<section class="card">
<?php if (!$history): ?>
    <p class="muted">You have not voted in any election yet.</p>
<?php else: ?>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Election</th><th>Voted on</th><th>Reference</th><th>Results</th></tr></thead>
        <tbody>
        <?php foreach ($history as $h): ?>
            <tr>
                <td data-label="Election"><a href="<?= e(url('voter/election.php?id=' . (int) $h['election_id'])) ?>"><?= e($h['title']) ?></a></td>
                <td data-label="Voted on"><?= e(format_dt($h['voted_at'])) ?></td>
                <td data-label="Reference">#<?= e((int) $h['vote_id']) ?></td>
                <td data-label="Results">
                    <?php if ($h['results_published']): ?>
                        <a href="<?= e(url('voter/results.php?id=' . (int) $h['election_id'])) ?>">View results</a>
                    <?php else: ?>
                        <span class="muted">Not published</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <p class="muted small">Ballot secrecy: your selected candidates are never shown.</p>
<?php endif; ?>
</section>
