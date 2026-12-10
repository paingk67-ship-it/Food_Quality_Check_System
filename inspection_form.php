<?php
// BP2 - CREATE a quality inspection (no id) / UPDATE one (with id)
require_once __DIR__ . '/includes/web.php';
$pdo = db();
$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
$editing = $id > 0;
$errors = [];
$fields = array_merge(['product_id', 'inspection_date', 'note'], array_keys(CRITERIA));
$v = array_fill_keys($fields, '');
$v['inspection_date'] = date('Y-m-d');

if ($editing) {
    $row = get_inspection($id);
    if (!$row) { set_flash('Inspection not found.'); redirect('inspections.php'); }
    foreach ($fields as $f) { $v[$f] = (string)$row[$f]; }
} elseif (isset($_GET['product_id'])) {
    $v['product_id'] = (string)(int)$_GET['product_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($fields as $f) {
        $v[$f] = trim(isset($_POST[$f]) && is_string($_POST[$f]) ? $_POST[$f] : '');
    }

    $st = $pdo->prepare('SELECT COUNT(*) FROM products WHERE id = ?');
    $st->execute([(int)$v['product_id']]);
    if ($st->fetchColumn() == 0) { $errors[] = 'Please select a product.'; }

    if (!valid_date($v['inspection_date'])) { $errors[] = 'Please enter a valid inspection date.'; }

    $scores = [];
    foreach (CRITERIA as $k => $label) {
        $n = filter_var($v[$k], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        if ($n === false) {
            $errors[] = $label . ' score must be a whole number from 1 to 5.';
        } else {
            $scores[$k] = $n;
        }
    }
    if (str_len($v['note']) > 500) { $errors[] = 'Note may not be longer than 500 characters.'; }

    if (!$errors) {
        list($avg, $result) = evaluate($scores['appearance'], $scores['color'], $scores['smell'], $scores['packaging']);
        if ($editing) {
            $st = $pdo->prepare('UPDATE inspections SET product_id=?, inspection_date=?, appearance=?, color=?,
                                 smell=?, packaging=?, average=?, result=?, note=? WHERE id=?');
            $st->execute([(int)$v['product_id'], $v['inspection_date'], $scores['appearance'], $scores['color'],
                          $scores['smell'], $scores['packaging'], $avg, $result, $v['note'], $id]);
            set_flash('Inspection updated successfully.');
            redirect('inspection_view.php?id=' . $id);
        }
        $st = $pdo->prepare('INSERT INTO inspections
            (product_id, inspection_date, appearance, color, smell, packaging, average, result, note)
            VALUES (?,?,?,?,?,?,?,?,?)');
        $st->execute([(int)$v['product_id'], $v['inspection_date'], $scores['appearance'], $scores['color'],
                      $scores['smell'], $scores['packaging'], $avg, $result, $v['note']]);
        set_flash('Inspection saved successfully.');
        redirect('inspection_result.php?id=' . (int)$pdo->lastInsertId());
    }
}

$products = $pdo->query('SELECT id, name, batch_no FROM products ORDER BY name')->fetchAll();

$title = $editing ? 'Edit Inspection' : 'New Quality Inspection'; $active = $editing ? 'inspections' : 'new';
require __DIR__ . '/includes/header.php';
?>
<h1><?= e($title) ?></h1>
<?= errors_html($errors) ?>
<form class="card" method="post" action="inspection_form.php<?= $editing ? '?id=' . $id : '' ?>">
  <?= csrf_field() ?>
  <div class="grid2">
    <div class="field"><label for="product_id">Product</label>
      <select id="product_id" name="product_id">
        <option value="">-- Select product --</option>
        <?php foreach ($products as $p): ?>
        <option value="<?= (int)$p['id'] ?>" <?= (string)$p['id'] === $v['product_id'] ? 'selected' : '' ?>>
          <?= e($p['name']) ?> (<?= e($p['batch_no']) ?>)</option>
        <?php endforeach; ?>
      </select></div>
    <div class="field"><label for="inspection_date">Inspection Date</label>
      <input id="inspection_date" type="date" name="inspection_date" value="<?= e($v['inspection_date']) ?>"></div>
  </div>
  <label>Quality Scores <span class="muted">(1 = Poor, 5 = Excellent)</span></label>
  <div class="grid4 field">
    <?php foreach (CRITERIA as $k => $label): ?>
    <div><label for="<?= e($k) ?>"><?= e($label) ?></label>
      <select id="<?= e($k) ?>" name="<?= e($k) ?>">
        <option value="">-</option>
        <?php for ($i = 1; $i <= 5; $i++): ?>
        <option value="<?= $i ?>" <?= $v[$k] === (string)$i ? 'selected' : '' ?>><?= $i ?></option>
        <?php endfor; ?>
      </select></div>
    <?php endforeach; ?>
  </div>
  <div class="field"><label for="note">Note (optional)</label><textarea id="note" name="note" maxlength="500"><?= e($v['note']) ?></textarea></div>
  <div class="actions">
    <button class="btn" type="submit"><?= $editing ? 'Update Inspection' : 'Submit Inspection' ?></button>
    <a class="btn gray" href="<?= $editing ? 'inspection_view.php?id=' . $id : 'inspections.php' ?>">Cancel</a>
  </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
