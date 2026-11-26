<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$id = (int)($_GET['id'] ?? 0);
$row = ['title' => '', 'excerpt' => '', 'body' => '', 'image' => null, 'course_id' => '', 'unit_title' => ''];
if ($id) {
    $st = $db->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Post not found.', 'error'); redirect('posts.php'); }
}
$courses = $db->query('SELECT id, title FROM courses ORDER BY title')->fetchAll();
$errors = [];
$f = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = array_merge($row, [
        'title' => post('title'), 'excerpt' => post('excerpt'), 'body' => post('body'),
        'course_id' => post('course_id'), 'unit_title' => post('unit_title'),
    ]);
    if (mb_strlen($f['title']) < 3 || mb_strlen($f['title']) > 200) $errors[] = 'Title must be 3-200 characters.';
    if (mb_strlen($f['excerpt']) > 300) $errors[] = 'Summary must be 300 characters or less.';
    if (mb_strlen($f['body']) < 10) $errors[] = 'Write the post content.';
    if ($f['course_id'] !== '' && !in_array((int)$f['course_id'], array_map('intval', array_column($courses, 'id')), true)) $errors[] = 'Choose a valid course.';
    if (mb_strlen($f['unit_title']) > 200) $errors[] = 'Unit name is too long.';
    $new = null;
    if (!$errors) {
        try { $new = upload_file($_FILES['image'] ?? [], 'posts', IMAGE_TYPES); }
        catch (RuntimeException $e) { $errors[] = $e->getMessage(); }
    }
    if (!$errors) {
        $image = $new ?? $row['image'];
        $slug = unique_slug($db, 'posts', $f['title'], $id);
        $courseId = $f['course_id'] === '' ? null : (int)$f['course_id'];
        $unit = $f['unit_title'] === '' ? null : $f['unit_title'];
        if ($id) {
            $db->prepare('UPDATE posts SET title=?, slug=?, excerpt=?, body=?, image=?, course_id=?, unit_title=? WHERE id=?')
               ->execute([$f['title'], $slug, $f['excerpt'], $f['body'], $image, $courseId, $unit, $id]);
            if ($new) delete_file($row['image']);
        } else {
            $db->prepare('INSERT INTO posts (title, slug, excerpt, body, image, course_id, unit_title) VALUES (?,?,?,?,?,?,?)')
               ->execute([$f['title'], $slug, $f['excerpt'], $f['body'], $image, $courseId, $unit]);
        }
        flash('Post saved.');
        redirect('posts.php');
    }
}
$adminPage = 'posts';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1><?= $id ? 'Edit' : 'New' ?> post</h1><a href="posts.php">← Back</a></div>
<form class="form" method="post" enctype="multipart/form-data" novalidate>
  <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?= csrf_field() ?>
  <div><label>Title *</label><input type="text" name="title" maxlength="200" value="<?= e($f['title']) ?>" required></div>
  <div><label>Short summary (max 300 characters)</label><input type="text" name="excerpt" maxlength="300" value="<?= e($f['excerpt']) ?>"></div>
  <div class="form-row">
    <div><label>Link to a course (optional)</label>
      <select name="course_id"><option value="">-- none (general blog post) --</option>
        <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)$f['course_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option><?php endforeach; ?>
      </select></div>
    <div><label>Unit name (optional)</label><input type="text" name="unit_title" maxlength="200" value="<?= e((string)$f['unit_title']) ?>" placeholder="e.g. Manage ICT Security">
      <small>Type it exactly as it appears in the course units so the course page can link to this tutorial.</small></div>
  </div>
  <div><label>Content * <small>(plain text; a blank line starts a new paragraph)</small></label><textarea name="body" rows="14"><?= e($f['body']) ?></textarea></div>
  <div><label>Cover image (optional)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
  <button class="btn btn-primary">Save post</button>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
