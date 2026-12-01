<?php
/**
 * File: app/controllers/AuthController.php
 * Purpose: registration, login and logout logic.
 * Used by: public/login.php, public/register.php, public/logout.php.
 */
class AuthController
{
    /** Handle the login page. Returns data for views/auth/login.php. */
    public static function login(): array
    {
        $errors = [];
        $input  = ['email' => ''];

        if (is_post()) {
            csrf_verify();

            $email    = clean($_POST['email'] ?? '');
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $input['email'] = $email;

            // --- brute-force protection (per session) ---
            $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'last' => 0];
            if ($attempts['count'] >= MAX_LOGIN_ATTEMPTS
                && (time() - $attempts['last']) < LOGIN_LOCKOUT_SECONDS) {
                $errors['general'] = 'Too many failed attempts. Please wait a few minutes and try again.';
            } elseif ($email === '' || $password === '') {
                $errors['general'] = 'Please enter your email and password.';
            } else {
                $user = User::findByEmail($email);

                // Always run password_verify (even for unknown emails) so timing does not reveal
                // whether an email is registered.
                $hash = $user['password_hash'] ?? password_hash('timing-dummy', PASSWORD_DEFAULT);
                $ok   = password_verify($password, $hash) && $user !== null;

                if ($ok) {
                    unset($_SESSION['login_attempts']);
                    auth_login($user);               // regenerates the session id
                    flash_set('success', 'Welcome back, ' . $user['username'] . '!');
                    redirect(dashboard_path($user['role']));
                }

                $attempts['count'] = ($attempts['count'] >= MAX_LOGIN_ATTEMPTS ? 0 : $attempts['count']) + 1;
                $attempts['last']  = time();
                $_SESSION['login_attempts'] = $attempts;
                // Generic message: do not reveal which part was wrong.
                $errors['general'] = 'Invalid email or password.';
            }
        }

        return ['pageTitle' => 'Login', 'errors' => $errors, 'input' => $input];
    }

    /** Handle the voter registration page. */
    public static function register(): array
    {
        $errors = [];
        $input  = ['username' => '', 'email' => ''];

        if (is_post()) {
            csrf_verify();

            $username = clean($_POST['username'] ?? '');
            $email    = strtolower(clean($_POST['email'] ?? ''));
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $confirm  = is_string($_POST['password_confirm'] ?? null) ? $_POST['password_confirm'] : '';
            $input = ['username' => $username, 'email' => $email];

            if ($username === '' || str_len($username) < 3 || str_len($username) > 50) {
                $errors['username'] = 'Full name must be between 3 and 50 characters.';
            } elseif (!preg_match("/^[\p{L}0-9 .'_-]+$/u", $username)) {
                $errors['username'] = 'Full name may only contain letters, numbers, spaces and . \' _ -';
            }

            if (!is_valid_email($email)) {
                $errors['email'] = 'Please enter a valid email address.';
            }

            $pwProblem = password_problem($password);
            if ($pwProblem !== '') {
                $errors['password'] = $pwProblem;
            }
            if ($password !== $confirm) {
                $errors['password_confirm'] = 'The two passwords do not match.';
            }

            if (!$errors && User::emailExists($email)) {
                $errors['email'] = 'This email address is already registered.';
            }

            if (!$errors) {
                try {
                    User::createVoter($username, $email, $password);
                } catch (PDOException $e) {
                    if ($e->getCode() === '23000') {       // unique email violated by a race
                        $errors['email'] = 'This email address is already registered.';
                    } else {
                        error_log('Registration failed: ' . $e->getMessage());
                        $errors['general'] = 'Registration failed. Please try again.';
                    }
                }
                if (!$errors) {
                    flash_set('success', 'Account created successfully. You can now log in.');
                    redirect('login.php');
                }
            }
        }

        return ['pageTitle' => 'Register', 'errors' => $errors, 'input' => $input];
    }

    /** Logout is POST-only and CSRF protected, so other sites cannot log a user out. */
    public static function logout(): void
    {
        if (!is_post()) {
            redirect(auth_check() ? dashboard_path(auth_role()) : 'index.php');
        }
        csrf_verify();
        auth_logout();
        flash_set('success', 'You have been logged out.');
        redirect('login.php');
    }
}
