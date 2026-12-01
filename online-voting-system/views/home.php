<?php
/**
 * File: views/home.php
 * Purpose: public home page. Data: $published (array of published elections).
 */
?>
<section class="hero">
    <h1>Vote securely. Count automatically.</h1>
    <p>A web-based election platform where administrators run elections and registered voters cast exactly one vote per election.</p>
    <div class="hero-actions">
        <?php if (auth_check()): ?>
            <a class="btn btn-primary btn-lg" href="<?= e(url(dashboard_path(auth_role()))) ?>">Go to my dashboard</a>
        <?php else: ?>
            <a class="btn btn-primary btn-lg" href="<?= e(url('register.php')) ?>">Register to vote</a>
            <a class="btn btn-outline btn-lg" href="<?= e(url('login.php')) ?>">Log in</a>
        <?php endif; ?>
    </div>
</section>

<section class="grid grid-3">
    <article class="card">
        <h2>One person, one vote</h2>
        <p>The database enforces a single vote per voter in every election, so duplicates are impossible.</p>
    </article>
    <article class="card">
        <h2>Transparent candidates</h2>
        <p>Read every candidate's manifesto before deciding, and search candidates instantly.</p>
    </article>
    <article class="card">
        <h2>Automatic counting</h2>
        <p>Results are calculated from stored votes and published only when the administrator decides.</p>
    </article>
</section>

<?php if (!empty($published)): ?>
<section class="card">
    <h2>Recently published results</h2>
    <ul class="plain-list">
        <?php foreach ($published as $p): ?>
            <li>
                <strong><?= e($p['title']) ?></strong>
                <span class="muted">&middot; <?= e((int) $p['vote_count']) ?> votes &middot; ended <?= e(format_dt($p['end_time'])) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="muted">Log in to view the full results.</p>
</section>
<?php endif; ?>
