<?php
/**
 * File: app/helpers/validation.php
 * Purpose: server-side validation helpers. JavaScript validation is only a convenience;
 * these functions are the real protection.
 */

/** Trim a submitted string (non-strings become empty). */
function clean(?string $value): string
{
    return is_string($value) ? trim($value) : '';
}

/** Length in characters (multibyte safe). */
function str_len(string $value): int
{
    return mb_strlen($value, 'UTF-8');
}

function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && str_len($email) <= 150;
}

/**
 * Password policy: 8-72 chars (bcrypt limit), at least one letter and one number.
 * Returns an error message or '' when valid.
 */
function password_problem(string $password): string
{
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (strlen($password) > 72) {
        return 'Password must be at most 72 characters long.';
    }
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        return 'Password must contain at least one letter and one number.';
    }
    return '';
}

/** Parse a value from <input type="datetime-local"> ("2026-11-24T09:30"). Returns DateTime or null. */
function parse_datetime_local(string $value): ?DateTime
{
    $dt = DateTime::createFromFormat('Y-m-d\TH:i', $value);
    $errors = DateTime::getLastErrors();
    if ($dt === false || ($errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
        return null;
    }
    return $dt;
}
