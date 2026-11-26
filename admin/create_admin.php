<?php
// Creates the FIRST admin account. It refuses to run once any admin exists.
require_once __DIR__ . '/../includes/init.php';
$db = getDB() or exit('Database unavailable.');
if ((int)$db->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
    exit('An admin already exists. This page is disabled. You may delete admin/create_admin.php.');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = post('username'); $p = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $u)) $errors[] = 'Username: 4-30 letters, numbers or underscore.';
    if (strlen($p) < 10) $errors[] = 'Password must be at least 10 characters.';
    if ($p !== $p2) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $db->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')
           ->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
        flash('Admin created. You can log in now.');
        redirect('login.php');
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title>Create Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/extra.css">
</head><body style="background:var(--bg-alt)"><div class="login-box">
  <h1 style="text-align:center;margin-bottom:1rem">Create first admin</h1>
  <form class="form" method="post" autocomplete="off">
    <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?= csrf_field() ?>
    <div><label>Username</label><input type="text" name="username" required></div>
    <div><label>Password (10+ characters)</label><input type="password" name="password" required></div>
    <div><label>Repeat password</label><input type="password" name="password2" required></div>
    <button class="btn btn-primary">Create admin</button>
  </form></div></body></html>
