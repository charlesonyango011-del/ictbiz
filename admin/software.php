<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $db->prepare('DELETE FROM software WHERE id = ?')->execute([(int)post('id')]);
    flash('Software listing deleted.');
    redirect('software.php');
}
$rows = $db->query('SELECT s.*, c.name AS category FROM software s JOIN categories c ON c.id = s.category_id ORDER BY c.name, s.name')->fetchAll();
$adminPage = 'software';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Software listings</h1><a class="btn btn-primary" href="software_form.php">+ Add software</a></div>
<div class="table-wrap"><table class="table">
  <tr><th>Name</th><th>Category</th><th>Licence</th><th>Official link</th><th></th></tr>
  <?php foreach ($rows as $s): ?>
  <tr><td><?= e($s['name']) ?></td><td><?= e($s['category']) ?></td><td><?= $s['is_free'] ? 'Free' : 'Paid' ?></td>
    <td><a href="<?= e($s['official_url']) ?>" target="_blank" rel="noopener noreferrer">Open ↗</a></td>
    <td class="actions"><a class="btn btn-outline btn-sm" href="software_form.php?id=<?= (int)$s['id'] ?>">Edit</a>
      <form method="post" data-confirm="Delete this listing?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5">No listings yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
