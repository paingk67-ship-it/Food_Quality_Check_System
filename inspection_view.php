<?php
// BP3 - READ inspection details (with Edit / Delete)
require_once __DIR__ . '/includes/web.php';
$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
$r = get_inspection($id);
if (!$r) { set_flash('Inspection not found.'); redirect('inspections.php'); }

$title = 'Inspection Details'; $active = 'inspections';
require __DIR__ . '/includes/header.php';
?>
<h1>Inspection Details</h1>
<div class="card">
  <div class="between">
    <div><span class="muted">Product</span><br><b><?= e($r['pname']) ?> · <?= e($r['batch_no']) ?></b></div>
    <div style="text-align:right"><span class="muted">Date</span><br><b><?= e(fmt_date($r['inspection_date'])) ?></b></div>
  </div>
  <?= scores_html($r) ?>
  <?= avg_html($r) ?>
  <p><b>Note:</b> <?= ($r['note'] !== null && $r['note'] !== '') ? e($r['note']) : '<span class="muted">None</span>' ?></p>
  <div class="actions">
    <a class="btn outline" href="inspection_form.php?id=<?= $id ?>">Edit</a>
    <button class="btn red" type="button"
      data-action="inspection_delete.php?id=<?= $id ?>"
      data-text="<?= e('The inspection of ' . $r['pname'] . ' on ' . fmt_date($r['inspection_date']) . ' will be permanently removed.') ?>"
      onclick="confirmDelete(this)">Delete</button>
    <a class="btn gray" href="inspections.php">Back to Records</a>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
