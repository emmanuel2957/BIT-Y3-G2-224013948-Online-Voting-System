<?php
/**
 * File: views/errors/error.php
 * Purpose: generic error page (403, 404, 405, 419, 500). Variables come from show_error_page().
 */
?>
<section class="card error-card">
    <p class="error-code"><?= e($errorCode) ?></p>
    <h1><?= e($errorTitle) ?></h1>
    <p><?= e($errorMessage) ?></p>
    <?php if (!empty($errorDetail)): ?>
        <pre class="debug"><?= e($errorDetail) ?></pre>
    <?php endif; ?>
    <p>
        <a class="btn btn-primary" href="<?= e(url(auth_check() ? dashboard_path(auth_role()) : 'index.php')) ?>">Go to the start page</a>
    </p>
</section>
