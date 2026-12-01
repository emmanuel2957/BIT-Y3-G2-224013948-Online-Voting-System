<?php
/**
 * File: app/helpers/csrf.php
 * Purpose: CSRF protection. Every state-changing form (POST) must contain csrf_field()
 * and every POST handler must call csrf_verify() first.
 */

/** Return (and create if necessary) the session CSRF token. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input to place inside every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Stop the request with HTTP 419 unless the submitted token matches the session token. */
function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    $real = $_SESSION['csrf_token'] ?? '';
    if (!is_string($sent) || $real === '' || !hash_equals($real, $sent)) {
        abort(419, 'Your form session is invalid or has expired. Please go back, refresh the page and try again.');
    }
}
