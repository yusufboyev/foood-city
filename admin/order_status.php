<?php
// admin/order_status.php — xonatir uslubidagi ovoz endpointi (JSON)
require_once __DIR__ . '/../config/db.php';
require_admin();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$latest = 0;
foreach (store_load()['orders'] ?? [] as $o) {
    if (($o['status'] ?? 'new') === 'new') {
        $latest = max($latest, (int)($o['id'] ?? 0));
    }
}
echo json_encode(['latest_new_order_id' => $latest], JSON_UNESCAPED_UNICODE);
