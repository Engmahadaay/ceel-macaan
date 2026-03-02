<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
header('Content-Type: application/json');
$cid = (int)($_GET['customer'] ?? 0);
if (!$cid) { echo json_encode(['prev'=>0]); exit; }
try {
    $stmt = getDb()->prepare('SELECT current_reading FROM meter_readings WHERE customer_id = ? ORDER BY reading_date DESC LIMIT 1');
    $stmt->execute([$cid]);
    $r = $stmt->fetch();
    echo json_encode(['prev' => $r ? (float)$r['current_reading'] : 0]);
} catch (Throwable $e) { echo json_encode(['prev'=>0]); }
