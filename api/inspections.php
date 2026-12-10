<?php
/*
 * REST endpoint 2:  GET /api/inspections
 * Open quality inspection records with pass/fail summary counts.
 * Optional query parameters:  result (Pass|Fail), from, to (YYYY-MM-DD), product_id
 */
require_once __DIR__ . '/../includes/api.php';
api_boot();

$errors = [];
$result = api_param('result', $errors, 10);
$from = api_param('from', $errors, 10);
$to = api_param('to', $errors, 10);
$productId = api_param('product_id', $errors, 10);

if ($result !== null && $result !== 'Pass' && $result !== 'Fail') {
    $errors['result'][] = 'The result must be Pass or Fail.';
}
if ($from !== null && !valid_date($from)) {
    $errors['from'][] = 'The from date must use the format YYYY-MM-DD.';
    $from = null;
}
if ($to !== null && !valid_date($to)) {
    $errors['to'][] = 'The to date must use the format YYYY-MM-DD.';
    $to = null;
}
if ($from !== null && $to !== null && $to < $from) {
    $errors['to'][] = 'The to date must be on or after the from date.';
}
if ($productId !== null && filter_var($productId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    $errors['product_id'][] = 'The product_id must be a positive whole number.';
}
if ($errors) {
    api_error('Invalid query parameters.', 422, $errors);
}

$sql = 'SELECT i.*, p.name AS pname, p.category AS pcategory, p.batch_no AS pbatch
        FROM inspections i JOIN products p ON p.id = i.product_id WHERE 1=1';
$args = [];
if ($result !== null)    { $sql .= ' AND i.result = ?';          $args[] = $result; }
if ($from !== null)      { $sql .= ' AND i.inspection_date >= ?'; $args[] = $from; }
if ($to !== null)        { $sql .= ' AND i.inspection_date <= ?'; $args[] = $to; }
if ($productId !== null) { $sql .= ' AND i.product_id = ?';       $args[] = (int)$productId; }
$sql .= ' ORDER BY i.inspection_date DESC, i.id DESC';

$st = db()->prepare($sql);
$st->execute($args);
$rows = $st->fetchAll();

$data = [];
$passed = 0;
foreach ($rows as $r) {
    if ($r['result'] === 'Pass') {
        $passed++;
    }
    $data[] = [
        'id'              => (int)$r['id'],
        'inspection_date' => $r['inspection_date'],
        'product'         => [
            'id'       => (int)$r['product_id'],
            'name'     => $r['pname'],
            'category' => $r['pcategory'],
            'batch_no' => $r['pbatch'],
        ],
        'scores' => [
            'appearance' => (int)$r['appearance'],
            'color'      => (int)$r['color'],
            'smell'      => (int)$r['smell'],
            'packaging'  => (int)$r['packaging'],
        ],
        'average' => (float)$r['average'],
        'result'  => $r['result'],
        'note'    => $r['note'],
    ];
}
$total = count($data);

api_json([
    'success' => true,
    'filters' => [
        'result'     => $result,
        'from'       => $from,
        'to'         => $to,
        'product_id' => $productId !== null ? (int)$productId : null,
    ],
    'summary' => [
        'total'     => $total,
        'passed'    => $passed,
        'failed'    => $total - $passed,
        'pass_rate' => $total > 0 ? round($passed * 100 / $total, 1) : 0,
    ],
    'count' => $total,
    'data'  => $data,
]);
