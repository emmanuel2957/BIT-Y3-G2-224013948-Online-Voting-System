<?php
/**
 * File: app/helpers/auth.php
 * Purpose: session handling, login state and role-based access control.
 */

/** Start a hardened PHP session. Called once from init.php. */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    ini_set('session.use_strict_mode', '1');       // reject unknown session ids
    ini_set('session.use_only_cookies', '1');      // never accept ids in the URL
    ini_set('session.cookie_httponly', '1');       // JavaScript cannot read the cookie
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('OVSSESSID');
    session_start();

    // Idle timeout: log the user out after SESSION_IDLE_TIMEOUT seconds of inactivity.
    if (isset($_SESSION['user'], $_SESSION['last_activity'])
        && (time() - $_SESSION['last_activity']) > SESSION_IDLE_TIMEOUT) {
        unset($_SESSION['user']);
        flash_set('info', 'You were logged out because of inactivity.');
    }
    $_SESSION['last_activity'] = time();
}

function auth_check(): bool
{
    return !empty($_SESSION['user']['id']);
}

/** Current user array ['id','username','email','role'] or null. */
function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function auth_id(): int
{
    return (int) ($_SESSION['user']['id'] ?? 0);
}

function auth_role(): string
{
    return (string) ($_SESSION['user']['role'] ?? '');
}

/** Log a user in. The session id is regenerated to prevent session fixation. */
function auth_login(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'       => (int) $user['user_id'],
        'username' => $user['username'],
        'email'    => $user['email'],
        'role'     => $user['role'],
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));   // fresh token for the new session
    $_SESSION['last_activity'] = time();
}

/** Destroy the session completely (data + cookie). */
function auth_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    start_secure_session();          // fresh, empty session so a flash message can be shown
    session_regenerate_id(true);
}

/** Where each role lands after login. */
function dashboard_path(string $role): string
{
    return $role === 'admin' ? 'admin/dashboard.php' : 'voter/dashboard.php';
}

/** Page guard: user must be logged in, otherwise go to the login page. */
function require_login(): void
{
    if (!auth_check()) {
        flash_set('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

/** Page guard: user must have the given role ('admin' or 'voter'). */
function require_role(string $role): void
{
    require_login();
    if (auth_role() !== $role) {
        abort(403, 'You do not have permission to open this page.');
    }
}

/** Page guard for login/register pages: logged-in users go to their dashboard. */
function require_guest(): void
{
    if (auth_check()) {
        redirect(dashboard_path(auth_role()));
    }
}
