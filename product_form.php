<?php
// BP1 - CREATE (no id) and UPDATE (with id)
require_once __DIR__ . '/includes/web.php';
$pdo = db();
$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
$editing = $id > 0;
$errors = [];
$v = ['name' => '', 'category' => '', 'batch_no' => '', 'description' => ''];

if ($editing) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        set_flash('Product not found.');
        redirect('products.php');
    }
    foreach ($v as $k => $_) { $v[$k] = (string)$row[$k]; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($v as $k => $_) {
        $v[$k] = trim(isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '');
    }

    if ($v['name'] === '') { $errors[] = 'Product name is required.'; }
    elseif (str_len($v['name']) > 100) { $errors[] = 'Product name may not be longer than 100 characters.'; }

    if (!in_array($v['category'], CATEGORIES, true)) { $errors[] = 'Please select a category.'; }

    if ($v['batch_no'] === '') {
        $errors[] = 'Batch / reference number is required.';
    } elseif (str_len($v['batch_no']) > 50) {
        $errors[] = 'Batch / reference number may not be longer than 50 characters.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM products WHERE batch_no = ? AND id <> ?');
        $st->execute([$v['batch_no'], $id]);
        if ($st->fetchColumn() > 0) { $errors[] = 'This batch / reference number already exists.'; }
    }
    if (str_len($v['description']) > 500) { $errors[] = 'Description may not be longer than 500 characters.'; }

    if (!$errors) {
        if ($editing) {
            $st = $pdo->prepare('UPDATE products SET name=?, category=?, batch_no=?, description=? WHERE id=?');
            $st->execute([$v['name'], $v['category'], $v['batch_no'], $v['description'], $id]);
            set_flash('Product updated successfully.');
        } else {
            $st = $pdo->prepare('INSERT INTO products (name, category, batch_no, description) VALUES (?,?,?,?)');
            $st->execute([$v['name'], $v['category'], $v['batch_no'], $v['description']]);
            $id = (int)$pdo->lastInsertId();
            set_flash('Product created successfully.');
        }
        redirect('product_view.php?id=' . $id);
    }
}

$title = $editing ? 'Edit Product' : 'Add Product'; $active = 'products';
require __DIR__ . '/includes/header.php';
?>
<h1><?= e($title) ?></h1>
<?= errors_html($errors) ?>
<form class="card" method="post" action="product_form.php<?= $editing ? '?id=' . $id : '' ?>">
  <?= csrf_field() ?>
  <div class="grid2">
    <div class="field"><label for="name">Product Name</label><input id="name" name="name" maxlength="100" value="<?= e($v['name']) ?>"></div>
    <div class="field"><label for="category">Category</label>
      <select id="category" name="category">
        <option value="">-- Select --</option>
        <?php foreach (CATEGORIES as $c): ?>
        <option <?= $v['category'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select></div>
  </div>
  <div class="grid2">
    <div class="field"><label for="batch_no">Batch / Reference Number</label><input id="batch_no" name="batch_no" maxlength="50" value="<?= e($v['batch_no']) ?>"></div>
    <div></div>
  </div>
  <div class="field"><label for="description">Description</label><textarea id="description" name="description" maxlength="500"><?= e($v['description']) ?></textarea></div>
  <div class="actions">
    <button class="btn" type="submit"><?= $editing ? 'Update Product' : 'Save Product' ?></button>
    <a class="btn gray" href="<?= $editing ? 'product_view.php?id=' . $id : 'products.php' ?>">Cancel</a>
  </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
