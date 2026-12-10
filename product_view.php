<?php
// BP1 - READ: product details
require_once __DIR__ . '/includes/web.php';
$pdo = db();
$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);

$st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$st->execute([$id]);
$p = $st->fetch();
if (!$p) { set_flash('Product not found.'); redirect('products.php'); }

$st = $pdo->prepare('SELECT COUNT(*) FROM inspections WHERE product_id = ?');
$st->execute([$id]);
$count = (int)$st->fetchColumn();

$st = $pdo->prepare('SELECT * FROM inspections WHERE product_id = ? ORDER BY inspection_date DESC, id DESC LIMIT 1');
$st->execute([$id]);
$last = $st->fetch();

$title = 'Product Details'; $active = 'products';
require __DIR__ . '/includes/header.php';
?>
<h1>Product Details</h1>
<div class="card">
  <span class="badge cat"><?= e($p['category']) ?></span>
  <h2 style="margin:8px 0"><?= e($p['name']) ?></h2>
  <table class="detail">
    <tr><td>Product Name</td><td><?= e($p['name']) ?></td></tr>
    <tr><td>Category</td><td><?= e($p['category']) ?></td></tr>
    <tr><td>Batch / Reference No.</td><td><?= e($p['batch_no']) ?></td></tr>
    <tr><td>Description</td><td><?= e($p['description']) ?></td></tr>
    <tr><td>Total Inspections</td><td><?= $count ?></td></tr>
    <tr><td>Latest Result</td><td>
      <?php if ($last): ?><?= badge($last['result']) ?> (Average <?= number_format((float)$last['average'], 2) ?>)
      <?php else: ?><span class="muted">No inspections yet</span><?php endif; ?>
    </td></tr>
  </table>
  <div class="actions" style="margin-top:16px">
    <a class="btn green" href="inspection_form.php?product_id=<?= $id ?>">Inspect Product</a>
    <a class="btn outline" href="product_form.php?id=<?= $id ?>">Edit</a>
    <button class="btn red" type="button"
      data-action="product_delete.php?id=<?= $id ?>"
      data-text="<?= e($p['name'] . ' (' . $p['batch_no'] . ') and its inspection records will be permanently removed. This action cannot be undone.') ?>"
      onclick="confirmDelete(this)">Delete</button>
    <a class="btn gray" href="products.php">Back to List</a>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
