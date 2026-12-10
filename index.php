<?php
// Business Process 3 - Inspection Summary
require_once __DIR__ . '/includes/web.php';
$pdo = db();

$total  = (int)$pdo->query('SELECT COUNT(*) FROM inspections')->fetchColumn();
$passed = (int)$pdo->query("SELECT COUNT(*) FROM inspections WHERE result = 'Pass'")->fetchColumn();
$failed = $total - $passed;
$rate   = $total > 0 ? (int)round($passed * 100 / $total) : 0;
$recent = $pdo->query('SELECT i.*, p.name AS pname FROM inspections i
                       JOIN products p ON p.id = i.product_id
                       ORDER BY i.inspection_date DESC, i.id DESC LIMIT 5')->fetchAll();

$title = 'Summary'; $active = 'summary';
require __DIR__ . '/includes/header.php';
?>
<h1>Inspection Summary</h1>
<div class="kpis">
  <div class="kpi"><small>Total Inspections</small><div style="color:#0d6efd"><?= $total ?></div></div>
  <div class="kpi"><small>Passed</small><div style="color:#198754"><?= $passed ?></div></div>
  <div class="kpi"><small>Failed</small><div style="color:#dc3545"><?= $failed ?></div></div>
  <div class="kpi"><small>Pass Rate</small><div style="color:#0d6efd"><?= $rate ?>%</div></div>
</div>
<div class="card">
  <b>Passed vs Failed</b>
  <div class="bar"><div style="width:<?= $rate ?>%"></div></div>
  <div class="between muted"><span>Passed <?= $passed ?></span><span>Failed <?= $failed ?></span></div>
</div>
<div class="card">
  <b>Recent Inspections</b>
  <table>
    <tr><th>Date</th><th>Product</th><th>Average</th><th>Result</th></tr>
    <?php foreach ($recent as $r): ?>
    <tr>
      <td><?= e(fmt_date($r['inspection_date'])) ?></td>
      <td><b><?= e($r['pname']) ?></b></td>
      <td><?= number_format((float)$r['average'], 2) ?></td>
      <td><?= badge($r['result']) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$recent): ?><tr><td colspan="4" class="empty">No inspections recorded yet.</td></tr><?php endif; ?>
  </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
