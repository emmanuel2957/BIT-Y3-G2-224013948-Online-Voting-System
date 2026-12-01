<?php
/**
 * File: views/layouts/sidebar.php
 * Purpose: modern role-based side menu with icons and a profile card.
 * Included by header.php for logged-in users.
 */
if ($currentRole === 'admin') {
    $groups = [
        'Overview' => [
            ['admin/dashboard.php', ['admin/dashboard.php'], 'dashboard', 'Dashboard'],
        ],
        'Manage' => [
            ['admin/elections.php', ['admin/elections.php', 'admin/election_form.php', 'admin/election_view.php'], 'ballot', 'Elections'],
            ['admin/candidates.php', ['admin/candidates.php', 'admin/candidate_form.php'], 'candidate', 'Candidates'],
            ['admin/voters.php', ['admin/voters.php'], 'users', 'Registered voters'],
        ],
        'Monitor' => [
            ['admin/activity.php', ['admin/activity.php'], 'activity', 'Voting activity'],
            ['admin/results.php', ['admin/results.php'], 'chart', 'Results'],
        ],
    ];
} else {
    $groups = [
        'Overview' => [
            ['voter/dashboard.php', ['voter/dashboard.php'], 'dashboard', 'Dashboard'],
        ],
        'Voting' => [
            ['voter/elections.php', ['voter/elections.php', 'voter/election.php', 'voter/confirmation.php'], 'vote', 'Available elections'],
            ['voter/history.php', ['voter/history.php'], 'history', 'Voting history'],
            ['voter/results.php', ['voter/results.php'], 'chart', 'Published results'],
        ],
    ];
}
?>
<aside class="sidebar" aria-label="Section menu">
    <div class="side-profile">
        <span class="avatar avatar-lg" aria-hidden="true"><?= e(initials($currentUser['username'])) ?></span>
        <div>
            <strong><?= e($currentUser['username']) ?></strong>
            <small><?= $currentRole === 'admin' ? 'Administrator' : 'Registered voter' ?></small>
        </div>
    </div>

    <nav class="side-nav">
        <?php foreach ($groups as $title => $links): ?>
            <p class="sidebar-title"><?= e($title) ?></p>
            <?php foreach ($links as [$href, $files, $ico, $label]): ?>
                <a class="side-link<?= nav_active($files) ?>" href="<?= e(url($href)) ?>">
                    <?= icon($ico) ?><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="side-foot">
        <?= icon('shield') ?>
        <span>Your session is protected. One vote per election.</span>
    </div>
</aside>
