<?php
/**
 * File: views/auth/register.php
 * Purpose: voter registration form. Data: $errors, $input.
 */
?>
<section class="auth-wrap">
    <div class="card auth-card">
        <h1>Voter registration</h1>
        <p class="muted">Create an account to take part in elections.</p>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error" role="alert"><span><?= e($errors['general']) ?></span></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('register.php')) ?>" id="registerForm" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Full name</label>
                <input type="text" id="username" name="username" value="<?= e($input['username']) ?>" required minlength="3" maxlength="50" autocomplete="name">
                <?= field_error($errors, 'username') ?>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= e($input['email']) ?>" required maxlength="150" autocomplete="email">
                <?= field_error($errors, 'email') ?>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password" data-password-rule>
                <small class="hint">At least 8 characters, with a letter and a number.</small>
                <?= field_error($errors, 'password') ?>
            </div>
            <div class="form-group">
                <label for="password_confirm">Confirm password</label>
                <input type="password" id="password_confirm" name="password_confirm" required maxlength="72" autocomplete="new-password" data-match="password">
                <?= field_error($errors, 'password_confirm') ?>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        <p class="auth-switch">Already registered? <a href="<?= e(url('login.php')) ?>">Log in</a></p>
    </div>
</section>
