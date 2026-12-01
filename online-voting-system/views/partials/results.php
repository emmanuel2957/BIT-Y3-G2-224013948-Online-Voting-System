<?php
/**
 * File: views/partials/results.php
 * Purpose: results table shared by the admin and voter results pages.
 * Needs: $election (array), $summary (array from Vote::summarize()).
 */
?>
<section class="card">
    <h2><?= e($election['title']) ?></h2>
    <p class="muted">Voting period: <?= e(format_dt($election['start_time'])) ?> &ndash; <?= e(format_dt($election['end_time'])) ?> &middot; Total votes: <strong><?= e($summary['total']) ?></strong></p>

    <?php if (!$summary['has_votes']): ?>
        <div class="alert alert-info"><span>No votes were cast in this election.</span></div>
    <?php elseif ($summary['is_tie']): ?>
        <div class="winner-banner tie">
            <strong>It's a tie!</strong>
            <?php
            $names = array_map(fn($w) => $w['full_name'], $summary['winners']);
            ?>
            <span><?= e(implode(', ', $names)) ?> each received <?= e($summary['top']) ?> votes.</span>
        </div>
    <?php else: ?>
        <div class="winner-banner">
            <strong>Winner: <?= e($summary['winners'][0]['full_name']) ?></strong>
            <span><?= e($summary['winners'][0]['position']) ?> &middot; <?= e($summary['top']) ?> votes</span>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Candidate</th><th>Position</th><th class="num">Votes</th><th class="num">Share</th><th>Distribution</th></tr>
            </thead>
            <tbody>
            <?php foreach ($summary['rows'] as $i => $row): ?>
                <tr<?= $row['is_top'] ? ' class="row-top"' : '' ?>>
                    <td><?= e($i + 1) ?></td>
                    <td><?= e($row['full_name']) ?><?= $row['is_top'] ? ' <span class="badge badge-open">Leading</span>' : '' ?></td>
                    <td><?= e($row['position']) ?></td>
                    <td class="num"><?= e((int) $row['vote_count']) ?></td>
                    <td class="num"><?= e(number_format($row['percent'], 1)) ?>%</td>
                    <td>
                        <div class="bar" role="img" aria-label="<?= e($row['percent']) ?> percent">
                            <div class="bar-fill" style="width: <?= e(number_format($row['percent'], 1, '.', '')) ?>%"></div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
