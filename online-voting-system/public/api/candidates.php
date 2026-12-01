<?php
/**
 * File: public/api/candidates.php
 * Route: GET /api/candidates.php?election_id=1&search=john
 * Purpose: JSON API used by the live candidate search (Fetch API in assets/js/app.js).
 *
 * Rules
 *   - GET only, user must be logged in (session cookie is sent by fetch()).
 *   - election_id : required positive integer.
 *   - search      : optional text, max 100 characters.
 *   - Voters can only read candidates of non-draft elections; admins can read all.
 *   - Uses PDO prepared statements through the Candidate model.
 */
require __DIR__ . '/../../app/init.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

/** Send a JSON response and stop. */
function json_response(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Convert any unexpected exception into a JSON 500 (the page-level handler outputs HTML).
set_exception_handler(function (Throwable $e) {
    error_log('API error: ' . $e->getMessage());
    json_response(500, ['success' => false, 'error' => 'Server error. Please try again later.']);
});

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    json_response(405, ['success' => false, 'error' => 'Only GET requests are allowed.']);
}

if (!auth_check()) {
    json_response(401, ['success' => false, 'error' => 'Please log in first.']);
}

// ---- validate input ----
$electionId = request_id('election_id');
if ($electionId === null) {
    json_response(400, ['success' => false, 'error' => 'election_id must be a positive integer.']);
}

$search = clean(isset($_GET['search']) && is_string($_GET['search']) ? $_GET['search'] : '');
if (str_len($search) > 100) {
    json_response(400, ['success' => false, 'error' => 'Search text must be at most 100 characters.']);
}

// ---- authorise + fetch ----
$election = Election::find($electionId);
if (!$election || (auth_role() !== 'admin' && $election['status'] === 'draft')) {
    json_response(404, ['success' => false, 'error' => 'Election not found.']);
}

$candidates = Candidate::forElection($electionId, $search);
$data = array_map(function (array $c) {
    return [
        'candidate_id' => (int) $c['candidate_id'],
        'full_name'    => $c['full_name'],
        'position'     => $c['position'],
        'manifesto'    => (string) $c['manifesto'],
    ];
}, $candidates);

json_response(200, [
    'success'     => true,
    'election_id' => $electionId,
    'search'      => $search,
    'count'       => count($data),
    'data'        => $data,
]);
