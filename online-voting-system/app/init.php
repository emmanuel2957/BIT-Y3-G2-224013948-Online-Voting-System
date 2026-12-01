<?php
/**
 * File: app/init.php
 * Purpose: single entry include for every public page. It
 *   - loads configuration, helpers, models and controllers,
 *   - works out BASE_URL,
 *   - starts a hardened session,
 *   - installs a safe exception handler.
 * Every file in /public starts with: require __DIR__ . '/../app/init.php';
 */

require_once __DIR__ . '/config/app.php';

date_default_timezone_set(APP_TIMEZONE);
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

define('ROOT_PATH', dirname(__DIR__));
define('VIEW_PATH', ROOT_PATH . '/views');

// ---- Work out the public URL prefix (e.g. "/online-voting-system/public") ----
if (BASE_URL_OVERRIDE !== null) {
    define('BASE_URL', rtrim(BASE_URL_OVERRIDE, '/'));
} else {
    $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $pubDir  = realpath(ROOT_PATH . '/public');
    $base    = '';
    if ($docRoot && $pubDir && strpos($pubDir, $docRoot) === 0) {
        $base = str_replace('\\', '/', substr($pubDir, strlen($docRoot)));
    }
    define('BASE_URL', rtrim($base, '/'));
}

// ---- Helpers, database, models, controllers ----
require_once ROOT_PATH . '/app/config/database.php';
require_once ROOT_PATH . '/app/helpers/functions.php';
require_once ROOT_PATH . '/app/helpers/csrf.php';
require_once ROOT_PATH . '/app/helpers/validation.php';
require_once ROOT_PATH . '/app/helpers/auth.php';

require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/Election.php';
require_once ROOT_PATH . '/app/models/Candidate.php';
require_once ROOT_PATH . '/app/models/Vote.php';

require_once ROOT_PATH . '/app/controllers/AuthController.php';
require_once ROOT_PATH . '/app/controllers/AdminController.php';
require_once ROOT_PATH . '/app/controllers/ElectionController.php';
require_once ROOT_PATH . '/app/controllers/CandidateController.php';
require_once ROOT_PATH . '/app/controllers/VoteController.php';

// ---- Safe global error handling: log details, show a generic page ----
set_exception_handler(function (Throwable $e) {
    error_log('Unhandled exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    $detail = APP_DEBUG ? $e->getMessage() : '';
    show_error_page(500, 'Something went wrong', 'The system could not complete your request. Please try again later.', $detail);
});

start_secure_session();
