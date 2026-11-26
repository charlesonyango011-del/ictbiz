<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$editId = (int)($_GET['edit'] ?? 0);
$f = ['title' => '', 'description' => '', 'price_from' => '', 'icon' => '🛠️'];
if ($editId) {
    $st = $db->prepare('SELECT * FROM services WHERE id = ?');
    $st->execute([$editId]);
    $f = $st->fetch() ?: $f;
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (post('action') === 'delete') {
        $db->prepare('DELETE FROM services WHERE id = ?')->execute([(int)post('id')]);
        flash('Service deleted.');
        redirect('services.php');
    }
    $editId = (int)post('id');
    $f = ['title' => post('title'), 'description' => post('description'), 'price_from' => post('price_from'), 'icon' => post('icon') ?: '🛠️'];
    if (mb_strlen($f['title']) < 2 || mb_strlen($f['title']) > 150) $errors[] = 'Title must be 2-150 characters.';
    if ($f['price_from'] !== '' && (!is_numeric($f['price_from']) || $f['price_from'] < 0)) $errors[] = 'Price must be a number or blank.';
    if (mb_strlen($f['icon']) > 4) $errors[] = 'Icon: use a single emoji.';
    if (!$errors) {
        $price = $f['price_from'] === '' ? null : $f['price_from'];
        if ($editId) $db->prepare('UPDATE services SET title=?, description=?, price_from=?, icon=? WHERE id=?')->execute([$f['title'], $f['description'], $price, $f['icon'], $editId]);
        else         $db->prepare('INSERT INTO services (title, description, price_from, icon) VALUES (?,?,?,?)')->execute([$f['title'], $f['description'], $price, $f['icon']]);
        flash('Service saved.');
        redirect('services.php');
    }
}
$rows = $db->query('SELECT * FROM services ORDER BY id')->fetchAll();
$adminPage = 'services';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Services</h1></div>
<form class="form" method="post" style="margin-bottom:1.5rem" novalidate>
  <h3><?= $editId ? 'Edit service' : 'Add a service' ?></h3>
  <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $editId ?>">
  <div class="form-row">
    <div><label>Title *</label><input type="text" name="title" maxlength="150" value="<?= e($f['title']) ?>" required></div>
    <div><label>Price from (KES)</label><input type="number" name="price_from" min="0" step="0.01" value="<?= e((string)$f['price_from']) ?>"></div>
    <div><label>Icon (emoji)</label><input type="text" name="icon" maxlength="4" value="<?= e($f['icon']) ?>"></div>
  </div>
  <div><label>Description</label><textarea name="description" rows="3"><?= e($f['description']) ?></textarea></div>
  <div class="actions"><button class="btn btn-primary">Save</button><?php if ($editId): ?><a class="btn btn-outline" href="services.php">Cancel</a><?php endif; ?></div>
</form>
<div class="table-wrap"><table class="table">
  <tr><th></th><th>Title</th><th>From</th><th></th></tr>
  <?php foreach ($rows as $s): ?>
  <tr><td><?= e($s['icon']) ?></td><td><?= e($s['title']) ?></td><td><?= $s['price_from'] !== null ? formatPrice($s['price_from']) : '-' ?></td>
    <td class="actions"><a class="btn btn-outline btn-sm" href="services.php?edit=<?= (int)$s['id'] ?>">Edit</a>
      <form method="post" data-confirm="Delete this service?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr>
  <?php endforeach; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
