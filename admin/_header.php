<?php
// Shared admin layout (top part). Pages set $adminPage before including this.
require_once __DIR__ . '/../includes/init.php';
require_admin();
$adminPage = $adminPage ?? '';
$badge = ['enquiries' => 0, 'registrations' => 0, 'orders' => 0];
if ($hdb = getDB()) { try { $badge = admin_counts($hdb); } catch (Throwable $e) { /* tables missing: ignore */ } }
$adminNav = [
  'dashboard' => '📊 Dashboard', 'products' => '📦 Products', 'categories' => '🏷️ Categories',
  'courses' => '🎓 Courses', 'software' => '💿 Software', 'services' => '🛠️ Services',
  'posts' => '📝 Posts', 'enquiries' => '✉️ Enquiries', 'registrations' => '🧑‍🎓 Registrations', 'orders' => '🧾 Orders',
];
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= array_sum($badge) ? '(' . array_sum($badge) . ') ' : '' ?>Admin | <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/extra.css">
</head>
<body class="admin">
<aside class="admin-side">
  <strong class="brand">⚙️ <?= e(SITE_NAME) ?></strong>
  <?php foreach ($adminNav as $key => $label): ?>
    <a class="<?= $adminPage === $key ? 'active' : '' ?>"href="<?= BASE_URL ?>/admin/<?= $key ?>.php"><?= $label ?><?php if (!empty($badge[$key])): ?><span class="nbadge"><?= (int)$badge[$key] ?></span><?php endif; ?></a>
  <?php endforeach; ?>
  <a href="<?= BASE_URL ?>/index.php" target="_blank" rel="noopener">🌐 View site</a>
  <form method="post" action="<?= BASE_URL ?>/admin/logout.php"><?= csrf_field() ?><button class="linklike">🚪 Logout</button></form>
</aside>
<div class="admin-main">
<?php show_flash(); ?>
