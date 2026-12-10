<?php
// BP3 - READ inspection records with filters (product, result, date range) + CSV export
require_once __DIR__ . '/includes/web.php';
$get = function ($k) { return isset($_GET[$k]) && is_string($_GET[$k]) ? trim($_GET[$k]) : ''; };
$q = $get('q');
$result = $get('result');
$from = $get('from');
$to = $get('to');

$filterErrors = [];
if ($result !== '' && $result !== 'Pass' && $result !== 'Fail') { $filterErrors[] = 'Result must be Pass or Fail.'; $result = ''; }
if ($from !== '' && !valid_date($from)) { $filterErrors[] = 'The "From" date is not valid.'; $from = ''; }
if ($to !== '' && !valid_date($to)) { $filterErrors[] = 'The "To" date is not valid.'; $to = ''; }
if ($from !== '' && $to !== '' && $to < $from) { $filterErrors[] = 'The "To" date must be on or after the "From" date.'; $to = ''; }

$sql = 'SELECT i.*, p.name AS pname, p.batch_no AS pbatch FROM inspections i JOIN products p ON p.id = i.product_id WHERE 1=1';
$args = [];
if ($q !== '')      { $sql .= ' AND p.name LIKE ?';          $args[] = '%' . $q . '%'; }
if ($result !== '') { $sql .= ' AND i.result = ?';           $args[] = $result; }
if ($from !== '')   { $sql .= ' AND i.inspection_date >= ?'; $args[] = $from; }
if ($to !== '')     { $sql .= ' AND i.inspection_date <= ?'; $args[] = $to; }
$sql .= ' ORDER BY i.inspection_date DESC, i.id DESC';

$st = db()->prepare($sql);
$st->execute($args);
$rows = $st->fetchAll();

// CSV export of the currently filtered records
if ($get('export') === 'csv') {
    $safe = function ($s) { $s = (string)$s; return ($s !== '' && strpos('=+-@', $s[0]) !== false) ? "'" . $s : $s; };
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="inspections_' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Date', 'Product', 'Batch No', 'Appearance', 'Color', 'Smell', 'Packaging', 'Average', 'Result', 'Note']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['inspection_date'], $safe($r['pname']), $safe($r['pbatch']), $r['appearance'], $r['color'],
                       $r['smell'], $r['packaging'], number_format((float)$r['average'], 2), $r['result'], $safe($r['note'])]);
    }
    fclose($out);
    exit;
}

$passed = 0;
foreach ($rows as $r) { if ($r['result'] === 'Pass') { $passed++; } }
$failed = count($rows) - $passed;
$exportQuery = http_build_query(['q' => $q, 'result' => $result, 'from' => $from, 'to' => $to, 'export' => 'csv']);

$title = 'Inspections'; $active = 'inspections';
require __DIR__ . '/includes/header.php';
?>
<h1>Inspection Records</h1>
<?= errors_html($filterErrors) ?>
<form class="card filterbar" method="get" action="inspections.php">
  <div><label for="q">Search Product</label><input id="q" name="q" value="<?= e($q) ?>" placeholder="Product name"></div>
  <div><label for="result">Result</label>
    <select id="result" name="result">
      <option value="">All</option>
      <option <?= $result === 'Pass' ? 'selected' : '' ?>>Pass</option>
      <option <?= $result === 'Fail' ? 'selected' : '' ?>>Fail</option>
    </select></div>
  <div><label for="from">From</label><input id="from" type="date" name="from" value="<?= e($from) ?>"></div>
  <div><label for="to">To</label><input id="to" type="date" name="to" value="<?= e($to) ?>"></div>
  <div class="actions"><button class="btn" type="submit">Filter</button><a class="btn gray" href="inspections.php">Reset</a></div>
</form>
<div class="between">
  <p class="muted">Showing <?= count($rows) ?> records · Passed: <b style="color:#146c43"><?= $passed ?></b>
    · Failed: <b style="color:#b02a37"><?= $failed ?></b></p>
  <p><a class="btn sm outline" href="inspections.php?<?= e($exportQuery) ?>">Export CSV</a></p>
</div>
<div class="card" style="overflow-x:auto">
  <table>
    <tr><th>Date</th><th>Product</th><th>Appearance</th><th>Color</th><th>Smell</th><th>Packaging</th>
        <th>Average</th><th>Result</th><th></th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e(fmt_date($r['inspection_date'])) ?></td>
      <td><b><?= e($r['pname']) ?></b></td>
      <td><?= (int)$r['appearance'] ?></td><td><?= (int)$r['color'] ?></td>
      <td><?= (int)$r['smell'] ?></td><td><?= (int)$r['packaging'] ?></td>
      <td><b><?= number_format((float)$r['average'], 2) ?></b></td>
      <td><?= badge($r['result']) ?></td>
      <td><a class="btn sm outline" href="inspection_view.php?id=<?= (int)$r['id'] ?>">View</a></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="9" class="empty">No inspection records match the filters.</td></tr><?php endif; ?>
  </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
