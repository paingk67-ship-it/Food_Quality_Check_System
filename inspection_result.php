<?php
// BP2 - Saved inspection with calculated result
require_once __DIR__ . '/includes/web.php';
$r = get_inspection((int)(isset($_GET['id']) ? $_GET['id'] : 0));
if (!$r) { set_flash('Inspection not found.'); redirect('inspections.php'); }

$title = 'Inspection Result'; $active = 'new';
require __DIR__ . '/includes/header.php';
?>
<h1>Inspection Result</h1>
<div class="card">
  <div class="between">
    <div><span class="muted">Product</span><br><b><?= e($r['pname']) ?> · <?= e($r['batch_no']) ?></b></div>
    <div style="text-align:right"><span class="muted">Date</span><br><b><?= e(fmt_date($r['inspection_date'])) ?></b></div>
  </div>
  <?= scores_html($r) ?>
  <?= avg_html($r) ?>
  <?php if ($r['note'] !== null && $r['note'] !== ''): ?><p><b>Note:</b> <?= e($r['note']) ?></p><?php endif; ?>
  <div class="actions">
    <a class="btn" href="inspection_form.php">Record Another Inspection</a>
    <a class="btn outline" href="inspections.php">View All Inspections</a>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
