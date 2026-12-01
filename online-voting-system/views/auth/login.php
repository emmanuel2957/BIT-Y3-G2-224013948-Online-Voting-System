<?php
/**
 * File: views/auth/login.php
 * Purpose: login form. Data: $errors, $input. Posts to the same page (public/login.php).
 */
?>
<section class="auth-wrap">
    <div class="card auth-card">
        <h1>Log in</h1>
        <p class="muted">Administrators and registered voters log in here.</p>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error" role="alert"><span><?= e($errors['general']) ?></span></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('login.php')) ?>" id="loginForm" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= e($input['email']) ?>" required maxlength="150" autocomplete="email" autofocus>
                <?= field_error($errors, 'email') ?>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required maxlength="72" autocomplete="current-password">
                <?= field_error($errors, 'password') ?>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Log in</button>
        </form>
        <p class="auth-switch">New voter? <a href="<?= e(url('register.php')) ?>">Create an account</a></p>
    </div>
</section>
