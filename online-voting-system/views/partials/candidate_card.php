<?php
/**
 * File: views/partials/candidate_card.php
 * Purpose: one candidate card (server-rendered; assets/js/app.js builds identical markup for live search).
 * Needs: $c (candidate row), $canVote (bool).
 */
?>
<article class="candidate-card" data-id="<?= e((int) $c['candidate_id']) ?>">
    <h3><?= e($c['full_name']) ?></h3>
    <p class="candidate-position"><?= e($c['position']) ?></p>
    <p class="manifesto"><?= e(trim((string) $c['manifesto']) !== '' ? $c['manifesto'] : 'No manifesto provided.') ?></p>
    <?php if ($canVote): ?>
        <button type="button" class="btn btn-outline select-btn" data-id="<?= e((int) $c['candidate_id']) ?>" data-name="<?= e($c['full_name']) ?>">Select</button>
    <?php endif; ?>
</article>
