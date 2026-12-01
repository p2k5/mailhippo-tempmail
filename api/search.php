<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

function json_out($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_error(string $msg, int $code = 400): void {
    json_out(['ok' => false, 'error' => $msg], $code);
}

// POST /api/search?q=<term>&account_id=<id>
// Returns array of {id, subject, from_addr, to_addr, created_at, relevance}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_error('Method not allowed', 405);
}

$q = $_GET['q'] ?? '';
$account_id = (int)($_GET['account_id'] ?? 0);

if ($q === '' || $account_id <= 0) {
    json_out(['error' => 'query and account_id required'], 400);
}

session_boot();
$user = require_user();
if (!$user) json_error('unauthorized', 401);

$results = ft_search($q, $account_id);
json_out($results);