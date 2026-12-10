<?php
/* Health check for hosting / Docker: GET /health.php -> {"status":"ok"} */
require_once __DIR__ . '/includes/api.php';
header('Content-Type: application/json; charset=utf-8');
db()->query('SELECT 1')->fetchColumn();
echo json_encode(['status' => 'ok', 'driver' => config('db_driver')]);
