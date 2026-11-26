<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();
$courses = $db ? $db->query('SELECT id, title FROM courses WHERE is_active = 1 ORDER BY title')->fetchAll() : [];
$errors = [];
$f = ['course' => (int)($_GET['course'] ?? 0), 'name' => '', 'phone' => '', 'email' => '', 'edu' => '', 'mode' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = ['course' => (int)post('course'), 'name' => post('name'), 'phone' => post('phone'), 'email' => post('email'), 'edu' => post('edu'), 'mode' => post('mode')];
    if (post('hp_company') !== '') redirect(BASE_URL . '/index.php');          // honeypot: bots fill this hidden field

    $ids = array_column($courses, 'id');
    if (!in_array($f['course'], array_map('intval', $ids), true)) $errors[] = 'Please choose a course.';
    if (mb_strlen($f['name']) < 2 || mb_strlen($f['name']) > 100) $errors[] = 'Enter your full name.';
    if (!valid_phone($f['phone'])) $errors[] = 'Enter a valid Kenyan phone number.';
    if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email or leave it blank.';
    if (mb_strlen($f['edu']) > 100) $errors[] = 'Education level is too long.';
    if (!in_array($f['mode'], ['Physical', 'Online', 'Weekend', ''], true)) $errors[] = 'Invalid training option.';

    if (!$errors && $db) {
        try {
            $st = $db->prepare('INSERT INTO registrations (course_id, full_name, email, phone, education_level, preferred_mode) VALUES (?,?,?,?,?,?)');
            $st->execute([$f['course'], $f['name'], $f['email'] ?: null, normalize_phone($f['phone']), $f['edu'] ?: null, $f['mode'] ?: null]);
                        notify_admin('New course registration: ' . $f['name'], "Name: {$f['name']}\nPhone: " . normalize_phone($f['phone']) . "\nEmail: " . ($f['email'] ?: '-') . "\nCourse ID: {$f['course']}\n\nOpen it in the admin panel:\n" . site_url('/admin/registrations.php'), $f['email'] !== '' ? $f['email'] : null);
            redirect(BASE_URL . '/courses.php');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Could not save your registration. Please try again.';
        }
    }
}
$pageTitle = 'Course Registration';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Student Registration</h1><p>Fill in the form and we will contact you.</p></div></section>
<section class="section"><div class="container narrow">
  <form class="form" method="post" novalidate>
    <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?= csrf_field() ?>
    <div class="hp"><label>Leave empty</label><input type="text" name="hp_company" tabindex="-1" autocomplete="off"></div>
    <div><label>Course *</label>
      <select name="course" required>
        <option value="">-- choose a course --</option>
        <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $f['course'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option><?php endforeach; ?>
      </select></div>
    <div class="form-row">
      <div><label>Full name *</label><input type="text" name="name" maxlength="100" value="<?= e($f['name']) ?>" required></div>
      <div><label>Phone *</label><input type="tel" name="phone" placeholder="0712345678" value="<?= e($f['phone']) ?>" required></div>
    </div>
    <div class="form-row">
      <div><label>Email</label><input type="email" name="email" maxlength="150" value="<?= e($f['email']) ?>"></div>
      <div><label>Highest education level</label><input type="text" name="edu" maxlength="100" placeholder="e.g. KCSE, Certificate" value="<?= e($f['edu']) ?>"></div>
    </div>
    <div><label>Preferred training option</label>
      <select name="mode"><option value="">No preference</option>
        <?php foreach (['Physical', 'Online', 'Weekend'] as $m): ?><option <?= $f['mode'] === $m ? 'selected' : '' ?>><?= $m ?></option><?php endforeach; ?>
      </select></div>
    <button class="btn btn-primary">Submit Registration</button>
  </form>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
