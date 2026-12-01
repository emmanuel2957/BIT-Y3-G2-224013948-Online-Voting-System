<?php
/**
 * File: app/config/app.php
 * Purpose: global application settings (name, timezone, session and login limits).
 * Loaded by: app/init.php
 */

define('APP_NAME', 'Online Voting System');

// Set to true ONLY while developing. In production errors are logged, never shown.
define('APP_DEBUG', false);

// All election dates are stored and compared in this timezone.
define('APP_TIMEZONE', 'Africa/Johannesburg');

// Session settings
define('SESSION_IDLE_TIMEOUT', 1800);   // 30 minutes of inactivity logs the user out

// Simple brute-force protection on the login form
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 300);

// Leave null to auto-detect the URL of the /public folder (works in XAMPP and php -S).
// Set e.g. '/online-voting-system/public' only if auto-detection is wrong.
define('BASE_URL_OVERRIDE', null);
