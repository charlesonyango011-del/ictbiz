<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$id = (int)($_GET['id'] ?? 0);
$row = ['category_id' => '', 'name' => '', 'description' => '', 'purpose' => '', 'system_requirements' => '', 'official_url' => '', 'is_free' => 1];
if ($id) {
    $st = $db->prepare('SELECT * FROM software WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Not found.', 'error'); redirect('software.php'); }
}
$cats = $db->query("SELECT id, name FROM categories WHERE type = 'software' ORDER BY name")->fetchAll();
$errors = [];
$f = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = [
        'category_id' => post('category_id'), 'name' => post('name'), 'description' => post('description'), 'purpose' => post('purpose'),
        'system_requirements' => post('system_requirements'), 'official_url' => post('official_url'), 'is_free' => post('licence') === 'free' ? 1 : 0,
    ];
    if (mb_strlen($f['name']) < 2 || mb_strlen($f['name']) > 150) $errors[] = 'Name must be 2-150 characters.';
    if (!in_array((int)$f['category_id'], array_map('intval', array_column($cats, 'id')), true)) $errors[] = 'Choose a category.';
    if (!filter_var($f['official_url'], FILTER_VALIDATE_URL) || !preg_match('#^https://#i', $f['official_url']) || mb_strlen($f['official_url']) > 255)
        $errors[] = 'Enter the OFFICIAL vendor link starting with https://';
    if (mb_strlen($f['purpose']) > 255) $errors[] = 'Purpose is too long (max 255).';

    if (!$errors) {
        $vals = [$f['category_id'], $f['name'], $f['description'], $f['purpose'], $f['system_requirements'], $f['official_url'], $f['is_free']];
        if ($id) $db->prepare('UPDATE software SET category_id=?, name=?, description=?, purpose=?, system_requirements=?, official_url=?, is_free=? WHERE id=?')->execute([...$vals, $id]);
        else     $db->prepare('INSERT INTO software (category_id, name, description, purpose, system_requirements, official_url, is_free) VALUES (?,?,?,?,?,?,?)')->execute($vals);
        flash('Software saved.');
        redirect('software.php');
    }
}
$adminPage = 'software';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1><?= $id ? 'Edit' : 'Add' ?> software</h1><a href="software.php">← Back</a></div>
<form class="form" method="post" novalidate>
  <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?= csrf_field() ?>
  <div class="form-row">
    <div><label>Name *</label><input type="text" name="name" maxlength="150" value="<?= e($f['name']) ?>" required></div>
    <div><label>Category *</label><select name="category_id"><option value="">-- choose --</option>
      <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$f['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
  </div>
  <div><label>Description</label><textarea name="description" rows="3"><?= e($f['description']) ?></textarea></div>
  <div><label>Purpose (what it is used for)</label><input type="text" name="purpose" maxlength="255" value="<?= e($f['purpose']) ?>"></div>
  <div><label>System requirements</label><textarea name="system_requirements" rows="2"><?= e($f['system_requirements']) ?></textarea></div>
  <div class="form-row">
    <div><label>Official download/website link *</label><input type="url" name="official_url" maxlength="255" placeholder="https://..." value="<?= e($f['official_url']) ?>" required><small>Official vendor pages only. Never pirated or cracked copies.</small></div>
    <div><label>Licence</label><select name="licence"><option value="free" <?= $f['is_free'] ? 'selected' : '' ?>>Free</option><option value="paid" <?= !$f['is_free'] ? 'selected' : '' ?>>Paid / licensed</option></select></div>
  </div>
  <button class="btn btn-primary">Save software</button>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
