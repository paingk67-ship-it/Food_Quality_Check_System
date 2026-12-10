<?php
// Expects $title and $active to be set by the page before including.
$flash = pull_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> - <?= e(config('app_name')) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav>
  <a class="brand" href="index.php"><?= e(config('app_name')) ?></a>
  <div class="links">
    <?= nav_link($active, 'summary', 'index.php', 'Summary') ?>
    <?= nav_link($active, 'products', 'products.php', 'Products') ?>
    <?= nav_link($active, 'new', 'inspection_form.php', 'QC Inspector') ?>
    <?= nav_link($active, 'inspections', 'inspections.php', 'Inspections') ?>
    <?= nav_link($active, 'api', 'api-docs.php', 'Open Data API') ?>
  </div>
</nav>
<main>
<?php if ($flash !== ''): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>
