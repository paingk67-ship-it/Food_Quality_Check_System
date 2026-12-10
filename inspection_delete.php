<?php
// DELETE an inspection (POST only, CSRF-protected)
require_once __DIR__ . '/includes/web.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
    $st = db()->prepare('DELETE FROM inspections WHERE id = ?');
    $st->execute([$id]);
    set_flash('Inspection deleted.');
}
redirect('inspections.php');
