<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (post('action') === 'add') {
            $name = post('name'); $type = post('type');
            if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || !in_array($type, ['product', 'software'], true)) {
                flash('Enter a name (2-100 characters) and choose a type.', 'error');
            } else {
                $db->prepare('INSERT INTO categories (name, slug, type) VALUES (?,?,?)')
                   ->execute([$name, unique_slug($db, 'categories', $name), $type]);
                flash('Category added.');
            }
        } elseif (post('action') === 'delete') {
            $db->prepare('DELETE FROM categories WHERE id = ?')->execute([(int)post('id')]);
            flash('Category deleted.');
        }
    } catch (PDOException $e) {
        flash('Could not complete that. A category that is in use cannot be deleted.', 'error');
    }
    redirect('categories.php');
}
$cats = $db->query('SELECT * FROM categories ORDER BY type, name')->fetchAll();
$adminPage = 'categories';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Categories</h1></div>
<form class="form" method="post" style="margin-bottom:1.5rem">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="form-row">
    <div><label>Name</label><input type="text" name="name" maxlength="100" required></div>
    <div><label>Type</label><select name="type"><option value="product">Product category</option><option value="software">Software category</option></select></div>
  </div>
  <button class="btn btn-primary">Add category</button>
</form>
<div class="table-wrap"><table class="table">
  <tr><th>Name</th><th>Type</th><th></th></tr>
  <?php foreach ($cats as $c): ?>
  <tr><td><?= e($c['name']) ?></td><td><span class="badge"><?= e($c['type']) ?></span></td>
    <td><form method="post" data-confirm="Delete this category?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr>
  <?php endforeach; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
