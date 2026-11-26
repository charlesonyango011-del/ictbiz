<?php
require_once __DIR__ . '/init.php';
$current = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? SITE_NAME;

$nav = [
  'index.php'    => 'Home',
  'about.php'    => 'About',
  'shop.php'     => 'Shop',
  'courses.php'  => 'ICT Courses',
  'software.php' => 'Software',
  'services.php' => 'Services',
  'blog.php'     => 'Tutorials',
  'cart.php'     => '🛒 Cart',
  'contact.php'  => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/extra.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a href="<?= BASE_URL ?>/index.php" class="logo">💻 <?= e(SITE_NAME) ?></a>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="false">☰</button>
    <nav id="mainNav" class="main-nav">
      <?php foreach ($nav as $file => $label): ?>
        <a href="<?= BASE_URL ?>/<?= $file ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main>
<div class="container"><?php show_flash(); ?></div>
