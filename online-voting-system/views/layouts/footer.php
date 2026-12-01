<?php
/**
 * File: views/layouts/footer.php
 * Purpose: modern multi-column footer and JavaScript loader. Closes the layout opened in header.php.
 */
$footerLoggedIn = auth_check();
?>
    </main>
</div>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col footer-about">
            <a class="brand" href="<?= e(url($footerLoggedIn ? dashboard_path(auth_role()) : 'index.php')) ?>">
                <span class="brand-mark" aria-hidden="true"><?= icon('ballot') ?></span>
                <span class="brand-text"><?= e(APP_NAME) ?></span>
            </a>
            <p>A secure, transparent platform for running elections online. One person, one vote, counted automatically.</p>
        </div>

        <div class="footer-col">
            <h3>Quick links</h3>
            <ul>
                <?php if ($footerLoggedIn): ?>
                    <li><a href="<?= e(url(dashboard_path(auth_role()))) ?>">Dashboard</a></li>
                    <?php if (auth_role() === 'admin'): ?>
                        <li><a href="<?= e(url('admin/elections.php')) ?>">Elections</a></li>
                        <li><a href="<?= e(url('admin/results.php')) ?>">Results</a></li>
                    <?php else: ?>
                        <li><a href="<?= e(url('voter/elections.php')) ?>">Available elections</a></li>
                        <li><a href="<?= e(url('voter/results.php')) ?>">Published results</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                    <li><a href="<?= e(url('login.php')) ?>">Login</a></li>
                    <li><a href="<?= e(url('register.php')) ?>">Register</a></li>
                <?php endif; ?>
                <li><a href="<?= e(url('about.php')) ?>">About the system</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Security &amp; privacy</h3>
            <ul class="footer-badges">
                <li><?= icon('shield') ?>Hashed passwords</li>
                <li><?= icon('shield') ?>CSRF-protected forms</li>
                <li><?= icon('shield') ?>Ballot secrecy</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= e(date('Y')) ?> <?= e(APP_NAME) ?> &middot; Built with PHP, MySQL, HTML, CSS and JavaScript.</p>
    </div>
</footer>

<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
