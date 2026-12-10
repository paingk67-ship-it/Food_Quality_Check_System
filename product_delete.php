<?php
// BP1 - DELETE (POST only, CSRF-protected). Inspections are removed by ON DELETE CASCADE.
require_once __DIR__ . '/includes/web.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
    $st = db()->prepare('DELETE FROM products WHERE id = ?');
    $st->execute([$id]);
    set_flash('Product deleted.');
}
redirect('products.php');
