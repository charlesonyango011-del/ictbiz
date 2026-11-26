<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    $st = $db->prepare('SELECT file_path FROM course_materials WHERE course_id = ?');
    $st->execute([$id]);
    $paths = $st->fetchAll(PDO::FETCH_COLUMN);
    try {
        $db->prepare('DELETE FROM courses WHERE id = ?')->execute([$id]);   // units/materials cascade
        foreach ($paths as $path) delete_file($path);
        flash('Course deleted.');
    } catch (PDOException $e) {
        flash('This course has registrations, so it cannot be deleted. Untick "Active" instead.', 'error');
    }
    redirect('courses.php');
}
$rows = $db->query('SELECT c.*, (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.id) AS regs FROM courses c ORDER BY c.title')->fetchAll();
$adminPage = 'courses';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Courses</h1><a class="btn btn-primary" href="course_form.php">+ Add course</a></div>
<div class="table-wrap"><table class="table">
  <tr><th>Title</th><th>Provider</th><th>Fee</th><th>Registrations</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $c): ?>
  <tr>
    <td><?= e($c['title']) ?></td>
    <td><?= $c['provider_type'] === 'accredited' ? 'Accredited: ' . e($c['accrediting_body']) : 'Own training' ?></td>
    <td><?= $c['fee'] !== null ? formatPrice($c['fee']) : '-' ?></td>
    <td><?= (int)$c['regs'] ?></td>
    <td><span class="badge <?= $c['is_active'] ? 'green' : 'red' ?>"><?= $c['is_active'] ? 'Active' : 'Hidden' ?></span></td>
    <td class="actions">
      <a class="btn btn-outline btn-sm" href="course_form.php?id=<?= (int)$c['id'] ?>">Edit</a>
      <form method="post" data-confirm="Delete this course?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6">No courses yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
