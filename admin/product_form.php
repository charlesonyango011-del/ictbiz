<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$id = (int)($_GET['id'] ?? 0);
$row = ['name' => '', 'category_id' => '', 'description' => '', 'price' => '', 'stock_qty' => 0, 'image' => null, 'is_featured' => 0];
if ($id) {
    $st = $db->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Product not found.', 'error'); redirect('products.php'); }
}
$cats = $db->query("SELECT id, name FROM categories WHERE type = 'product' ORDER BY name")->fetchAll();
$errors = [];
$f = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = array_merge($row, [
        'name' => post('name'), 'category_id' => post('category_id'), 'description' => post('description'),
        'price' => post('price'), 'stock_qty' => post('stock_qty'), 'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
    ]);
    if (mb_strlen($f['name']) < 2 || mb_strlen($f['name']) > 150) $errors[] = 'Name must be 2-150 characters.';
    if (!in_array((int)$f['category_id'], array_map('intval', array_column($cats, 'id')), true)) $errors[] = 'Choose a category.';
    if (!is_numeric($f['price']) || $f['price'] < 0 || $f['price'] > 99999999) $errors[] = 'Enter a valid price.';
    if (!ctype_digit((string)$f['stock_qty'])) $errors[] = 'Stock must be a whole number (0 or more).';
    if (mb_strlen($f['description']) > 5000) $errors[] = 'Description is too long.';

    $new = null;
    if (!$errors) {
        try { $new = upload_file($_FILES['image'] ?? [], 'products', IMAGE_TYPES); }
        catch (RuntimeException $e) { $errors[] = $e->getMessage(); }
    }
    if (!$errors) {
        $image = $new ?? $row['image'];
        if ($id) {
            $db->prepare('UPDATE products SET category_id=?, name=?, description=?, price=?, stock_qty=?, image=?, is_featured=? WHERE id=?')
               ->execute([$f['category_id'], $f['name'], $f['description'], $f['price'], $f['stock_qty'], $image, $f['is_featured'], $id]);
            if ($new) delete_file($row['image']);
        } else {
            $db->prepare('INSERT INTO products (category_id, name, description, price, stock_qty, image, is_featured) VALUES (?,?,?,?,?,?,?)')
               ->execute([$f['category_id'], $f['name'], $f['description'], $f['price'], $f['stock_qty'], $image, $f['is_featured']]);
        }
        flash('Product saved.');
        redirect('products.php');
    }
}
$adminPage = 'products';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1><?= $id ? 'Edit' : 'Add' ?> product</h1><a href="products.php">← Back</a></div>
<form class="form" method="post" enctype="multipart/form-data" novalidate>
  <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?= csrf_field() ?>
  <div class="form-row">
    <div><label>Name *</label><input type="text" name="name" maxlength="150" value="<?= e($f['name']) ?>" required></div>
    <div><label>Category *</label>
      <select name="category_id"><option value="">-- choose --</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$f['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select></div>
  </div>
  <div><label>Description</label><textarea name="description" rows="4"><?= e($f['description']) ?></textarea></div>
  <div class="form-row">
    <div><label>Price (KES) *</label><input type="number" name="price" min="0" step="0.01" value="<?= e((string)$f['price']) ?>" required></div>
    <div><label>Stock quantity *</label><input type="number" name="stock_qty" min="0" step="1" value="<?= e((string)$f['stock_qty']) ?>" required></div>
  </div>
  <div><label>Photo (JPG, PNG or WebP, max 5MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    <?php if ($row['image']): ?><p><img class="thumb" src="<?= BASE_URL ?>/uploads/<?= e($row['image']) ?>" alt=""> <small>Current photo. Choose a file only to replace it.</small></p><?php endif; ?></div>
  <label><input type="checkbox" name="is_featured" <?= $f['is_featured'] ? 'checked' : '' ?>> Show on the Home page (featured)</label>
  <button class="btn btn-primary">Save product</button>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
