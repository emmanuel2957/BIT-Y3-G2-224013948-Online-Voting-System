<?php
/**
 * File: views/voter/confirmation.php
 * Purpose: confirmation after voting. Data: $election, $receipt. Never shows the chosen candidate.
 */
?>
<section class="card confirm-card">
    <div class="confirm-icon" aria-hidden="true">&#10003;</div>
    <h1>Vote recorded</h1>
    <p>Thank you for voting in <strong><?= e($election['title']) ?></strong>.</p>
    <p class="muted">Reference #<?= e((int) $receipt['vote_id']) ?> &middot; <?= e(format_dt($receipt['voted_at'])) ?></p>
    <p class="muted small">For ballot secrecy, this page does not display the candidate you chose.</p>
    <div class="button-row center">
        <a class="btn btn-primary" href="<?= e(url('voter/elections.php')) ?>">Back to elections</a>
        <a class="btn btn-outline" href="<?= e(url('voter/history.php')) ?>">My voting history</a>
    </div>
</section>
