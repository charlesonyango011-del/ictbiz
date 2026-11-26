<?php
require_once __DIR__ . '/../includes/init.php';
if (is_admin()) redirect('dashboard.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_SESSION['lock_until'] ?? 0) > time()) {
        $error = 'Too many failed attempts. Please wait 5 minutes.';
    } else {
        $db = getDB();
        $row = null;
        if ($db) {
            $st = $db->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
            $st->execute([post('username')]);
            $row = $st->fetch();
        }
        if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
            session_regenerate_id(true);                       // new session ID after login
            $_SESSION['admin_id'] = (int)$row['id'];
            $_SESSION['admin_name'] = $row['username'];
            unset($_SESSION['fails'], $_SESSION['lock_until']);
            redirect('dashboard.php');
        }
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= 5) { $_SESSION['lock_until'] = time() + 300; $_SESSION['fails'] = 0; }
        $error = 'Invalid username or password.';              // same message for both cases on purpose
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Admin Login | <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/extra.css">
</head><body style="background:var(--bg-alt)">
<div class="login-box">
  <h1 style="text-align:center;margin-bottom:1rem">🔐 Admin Login</h1>
  <form class="form" method="post" autocomplete="off">
    <?php show_flash(); ?>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <div><label>Username</label><input type="text" name="username" required autofocus></div>
    <div><label>Password</label><input type="password" name="password" required></div>
    <button class="btn btn-primary">Log in</button>
  </form>
  <p class="center"><a href="<?= BASE_URL ?>/index.php">← Back to website</a></p>
</div></body></html>
