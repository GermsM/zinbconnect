<?php
/**
 * Zinbconnect — Endpoint de synchronisation automatique MikroTik -> Azure (via WireGuard).
 *
 * Accepte uniquement les requêtes POST provenant du routeur WireGuard (10.100.0.2)
 * ou de localhost, authentifiées par le jeton SYNC_TOKEN (.env).
 */
declare(strict_types=1);

require_once __DIR__ . '/lib/security.php';
require_once __DIR__ . '/lib/tickets.php';
require_once __DIR__ . '/lib/routeros.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    json_out(['ok' => false, 'error' => 'methodNotAllowed']);
}

$remoteIp = (string)($_SERVER['REMOTE_ADDR'] ?? '');
if (!in_array($remoteIp, ['10.100.0.2', '127.0.0.1', '::1'], true)) {
    http_response_code(403);
    json_out(['ok' => false, 'error' => 'forbiddenIp']);
}

$expected = (string)(env('SYNC_TOKEN') ?? '');
$provided = (string)($_SERVER['HTTP_X_SYNC_TOKEN'] ?? '');
if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
    http_response_code(401);
    json_out(['ok' => false, 'error' => 'unauthorized']);
}

$csv = (string)file_get_contents('php://input');
if (trim($csv) === '') {
    http_response_code(400);
    json_out(['ok' => false, 'error' => 'emptyBody']);
}

$res = import_usage_csv($csv, 'mikrotik-auto');
json_out($res);
