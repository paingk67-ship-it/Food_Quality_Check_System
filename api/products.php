<?php
/*
 * REST endpoint 1:  GET /api/products
 * Open catalogue of food products with inspection count and latest result.
 * Optional query parameters:  q (search name/category/batch), category
 */
require_once __DIR__ . '/../includes/api.php';
api_boot();

$errors = [];
$q = api_param('q', $errors, 100);
$category = api_param('category', $errors, 50);
if ($errors) {
    api_error('Invalid query parameters.', 422, $errors);
}

$sql = 'SELECT * FROM products WHERE 1=1';
$args = [];
if ($q !== null) {
    $sql .= ' AND (name LIKE ? OR category LIKE ? OR batch_no LIKE ?)';
    $like = '%' . $q . '%';
    array_push($args, $like, $like, $like);
}
if ($category !== null) {
    $sql .= ' AND category LIKE ?';
    $args[] = $category;
}
$sql .= ' ORDER BY id';

$pdo = db();
$st = $pdo->prepare($sql);
$st->execute($args);
$products = $st->fetchAll();

// count and latest inspection per product (rows come newest first)
$count = [];
$latest = [];
$rows = $pdo->query('SELECT product_id, inspection_date, average, result FROM inspections
                     ORDER BY inspection_date DESC, id DESC')->fetchAll();
foreach ($rows as $r) {
    $pid = (int)$r['product_id'];
    $count[$pid] = isset($count[$pid]) ? $count[$pid] + 1 : 1;
    if (!isset($latest[$pid])) {
        $latest[$pid] = $r;
    }
}

$data = [];
foreach ($products as $p) {
    $pid = (int)$p['id'];
    $l = isset($latest[$pid]) ? $latest[$pid] : null;
    $data[] = [
        'id'                     => $pid,
        'name'                   => $p['name'],
        'category'               => $p['category'],
        'batch_no'               => $p['batch_no'],
        'description'            => $p['description'],
        'total_inspections'      => isset($count[$pid]) ? $count[$pid] : 0,
        'latest_result'          => $l ? $l['result'] : null,
        'latest_average'         => $l ? (float)$l['average'] : null,
        'latest_inspection_date' => $l ? $l['inspection_date'] : null,
    ];
}

api_json(['success' => true, 'count' => count($data), 'data' => $data]);
