<?php
// admin/orders_poll.php — yangi buyurtmalar soni (JSON) — ovoz uchun
require_once __DIR__ . '/../config/db.php';
require_admin();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(['new' => orders_new_count()], JSON_UNESCAPED_UNICODE);
