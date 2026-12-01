<?php
/**
 * File: app/helpers/functions.php
 * Purpose: small reusable helpers (escaping, URLs, redirects, flash messages, rendering).
 */

/** Escape output for HTML (XSS protection). Use on EVERY value printed from user/database data. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build a URL inside /public, e.g. url('login.php'). */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Redirect and stop. Only relative (internal) paths are ever passed in. */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Store a one-time message (type: success, error, info). */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Read and clear all flash messages. */
function flash_get(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Re-display a previously submitted value inside a form. */
function old(array $source, string $key, $default = '')
{
    return e($source[$key] ?? $default);
}

/** Format a database datetime for people: "24 Nov 2026, 09:30". */
function format_dt(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    return date('d M Y, H:i', strtotime($datetime));
}

/** Format a database datetime for <input type="datetime-local">. */
function dt_input(?string $datetime): string
{
    return $datetime ? date('Y-m-d\TH:i', strtotime($datetime)) : '';
}

/** Read an integer id from $_GET / $_POST safely. Returns null if missing or invalid. */
function request_id(string $key, string $source = 'GET'): ?int
{
    $data = $source === 'POST' ? $_POST : $_GET;
    if (!isset($data[$key])) {
        return null;
    }
    $id = filter_var($data[$key], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : (int) $id;
}

/**
 * Render a view inside the shared layout (header + sidebar + footer).
 * $view is a path below /views without ".php", e.g. 'admin/dashboard'.
 */
function render(string $view, array $data = []): void
{
    $viewFile = VIEW_PATH . '/' . $view . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $view);
    }
    extract($data, EXTR_SKIP);
    $pageTitle = $data['pageTitle'] ?? APP_NAME;
    require VIEW_PATH . '/layouts/header.php';
    require $viewFile;
    require VIEW_PATH . '/layouts/footer.php';
}

/** Show an error page (403, 404, 419, 500) and stop. */
function show_error_page(int $code, string $title, string $message, string $detail = ''): void
{
    if (!headers_sent()) {
        http_response_code($code);
    }
    $pageTitle = $title;
    try {
        $errorCode = $code;
        $errorTitle = $title;
        $errorMessage = $message;
        $errorDetail = $detail;
        require VIEW_PATH . '/layouts/header.php';
        require VIEW_PATH . '/errors/error.php';
        require VIEW_PATH . '/layouts/footer.php';
    } catch (Throwable $ignored) {
        echo '<h1>' . e($title) . '</h1><p>' . e($message) . '</p>';
    }
    exit;
}

function abort(int $code, string $message = ''): void
{
    $titles = [
        403 => 'Access denied',
        404 => 'Page not found',
        405 => 'Method not allowed',
        419 => 'Security check failed',
    ];
    show_error_page($code, $titles[$code] ?? 'Error', $message);
}

/** True when the current script is one of the given files (used to highlight menu links). */
function nav_active(array $files): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    foreach ($files as $file) {
        if (substr($script, -strlen($file)) === $file) {
            return ' active';
        }
    }
    return '';
}

/** Error text placeholder under a form field (JavaScript fills it too). */
function field_error(array $errors, string $key): string
{
    return '<span class="field-error" data-error-for="' . e($key) . '" role="alert">'
         . e($errors[$key] ?? '') . '</span>';
}

/** Coloured badge for an election state (draft, upcoming, open, ended, closed). */
function state_badge(string $state): string
{
    return '<span class="badge badge-' . e($state) . '">' . e(Election::stateLabel($state)) . '</span>';
}

/** Inline SVG icon (24x24, stroke style) used by the sidebar, header and footer. */
function icon(string $name): string
{
    $paths = [
        'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
        'ballot'    => '<path d="M4 8l8-5 8 5v2H4z"/><path d="M6 10v8M10 10v8M14 10v8M18 10v8M3 21h18"/>',
        'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.5a3.5 3.5 0 010 7M18 14.5c2 .6 3.5 2.4 3.5 5.5"/>',
        'candidate' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
        'activity'  => '<path d="M3 12h4l3-8 4 16 3-8h4"/>',
        'chart'     => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        'history'   => '<path d="M3 12a9 9 0 109-9 9 9 0 00-7 3.3L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
        'vote'      => '<path d="M4 14l8 8 8-8"/><path d="M8 10h8M12 2v12"/><path d="M3 22h18"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>',
        'shield'    => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'home'      => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>',
        'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'login'     => '<path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>',
        'user-plus' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M19 8v6M16 11h6"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" '
         . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . ($paths[$name] ?? '') . '</svg>';
}

/** Initials for the avatar circle, e.g. "Alice Moyo" -> "AM". */
function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        $out .= mb_strtoupper(mb_substr($p, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return $out !== '' ? $out : '?';
}

/** URL of a file in /public/assets with a "?v=<file time>" suffix so browsers reload it after changes. */
function asset(string $path): string
{
    $file = ROOT_PATH . '/public/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : time();
    return url($path) . '?v=' . $version;
}
