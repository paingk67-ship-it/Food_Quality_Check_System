<?php
// BP1 - READ: product list with search
require_once __DIR__ . '/includes/web.php';
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

if ($q !== '') {
    $like = '%' . $q . '%';
    $st = db()->prepare('SELECT * FROM products WHERE name LIKE ? OR category LIKE ? OR batch_no LIKE ? ORDER BY name');
    $st->execute([$like, $like, $like]);
} else {
    $st = db()->query('SELECT * FROM products ORDER BY id');
}
$rows = $st->fetchAll();

$title = 'Products'; $active = 'products';
require __DIR__ . '/includes/header.php';
?>
<div class="top"><h1>Food Products</h1><a class="btn" href="product_form.php">+ Add Product</a></div>
<form class="card searchbar" method="get" action="products.php">
  <input name="q" value="<?= e($q) ?>" placeholder="Search by product name, category or batch number">
  <button class="btn" type="submit">Search</button>
</form>
<div class="card">
  <table>
    <tr><th>Product Name</th><th>Category</th><th>Batch / Reference No.</th><th>Actions</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><b><?= e($r['name']) ?></b></td>
      <td><span class="badge cat"><?= e($r['category']) ?></span></td>
      <td><?= e($r['batch_no']) ?></td>
      <td><div class="actions">
        <a class="btn sm outline" href="product_view.php?id=<?= (int)$r['id'] ?>">View</a>
        <a class="btn sm gray" href="product_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <button class="btn sm red" type="button"
          data-action="product_delete.php?id=<?= (int)$r['id'] ?>"
          data-text="<?= e($r['name'] . ' (' . $r['batch_no'] . ') and its inspection records will be permanently removed. This action cannot be undone.') ?>"
          onclick="confirmDelete(this)">Delete</button>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4" class="empty">No products found.</td></tr><?php endif; ?>
  </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
