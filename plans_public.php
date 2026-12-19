<?php
/**
 * Zinbconnect — Tarifs publics pour le portail captif MikroTik.
 * Retourne la liste des forfaits en JSON avec CORS ouvert.
 */
declare(strict_types=1);

require_once __DIR__ . '/lib/security.php';
require_once __DIR__ . '/lib/tickets.php';

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

$plans = [];
foreach (plans_all() as $p) {
    $limitBytes = isset($p['data_limit_bytes']) && $p['data_limit_bytes'] !== '' && $p['data_limit_bytes'] !== null
        ? (int)$p['data_limit_bytes']
        : null;
    $plans[] = [
        'id'              => (int)$p['id'],
        'title'           => (string)($p['title'] ?? $p['name'] ?? ''),
        'rate'            => (int)round((float)($p['rate'] ?? 0)),
        'data_limit_mb'   => $limitBytes ? (int)round($limitBytes / 1048576) : null,
        'hotspot_profile' => (string)($p['hotspot_profile'] ?? 'code-usable'),
    ];
}

echo json_encode(['ok' => true, 'plans' => $plans], JSON_UNESCAPED_UNICODE);
