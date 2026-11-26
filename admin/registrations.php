<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    if (post('action') === 'delete') {
        $db->prepare('DELETE FROM registrations WHERE id = ?')->execute([$id]);
        flash('Registration deleted.');
    } elseif (in_array(post('status'), ['pending', 'confirmed', 'cancelled'], true)) {
        $db->prepare('UPDATE registrations SET status = ? WHERE id = ?')->execute([post('status'), $id]);
        flash('Status updated.');
    }
    redirect('registrations.php');
}
$rows = $db->query('SELECT r.*, c.title AS course FROM registrations r JOIN courses c ON c.id = r.course_id ORDER BY r.created_at DESC LIMIT 300')->fetchAll();
$adminPage = 'registrations';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Student registrations</h1></div>
<div class="table-wrap"><table class="table">
  <tr><th>Student</th><th>Contact</th><th>Course</th><th>Details</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><strong><?= e($r['full_name']) ?></strong><br><small><?= e($r['created_at']) ?></small></td>
    <td><?= e($r['email'] ?: '') ?><br><a target="_blank" rel="noopener" href="https://wa.me/<?= e($r['phone']) ?>"><?= e($r['phone']) ?> 💬</a></td>
    <td><?= e($r['course']) ?></td>
    <td><?= e($r['education_level'] ?: '-') ?><br><small><?= e($r['preferred_mode'] ?: '') ?></small></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <select name="status" onchange="this.form.submit()"><?php foreach (['pending', 'confirmed', 'cancelled'] as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></form></td>
    <td><form method="post" data-confirm="Delete this registration?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6">No registrations yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
