<?php
// Simple DB connectivity test for local debugging
header('Content-Type: application/json');
require_once __DIR__ . '/config/db.php';
try {
    $pdo = DB::connect();
    // run a lightweight query
    $stmt = $pdo->query('SELECT 1');
    $ok = $stmt->fetchColumn();
    echo json_encode(['status' => 'success', 'message' => 'DB connected', 'test' => (int)$ok]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}