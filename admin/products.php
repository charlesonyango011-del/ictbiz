<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    $st = $db->prepare('SELECT image FROM products WHERE id = ?');
    $st->execute([$id]);
    $img = $st->fetchColumn();
    $db->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    delete_file($img ?: null);
    flash('Product deleted.');
    redirect('products.php');
}
$rows = $db->query('SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC')->fetchAll();
$adminPage = 'products';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Products</h1><a class="btn btn-primary" href="product_form.php">+ Add product</a></div>
<div class="table-wrap"><table class="table">
  <tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th></th></tr>
  <?php foreach ($rows as $p): ?>
  <tr>
    <td><?php if ($p['image']): ?><img class="thumb" src="<?= BASE_URL ?>/uploads/<?= e($p['image']) ?>" alt=""><?php else: ?>📦<?php endif; ?></td>
    <td><?= e($p['name']) ?></td><td><?= e($p['category']) ?></td><td><?= formatPrice($p['price']) ?></td>
    <td><span class="badge <?= $p['stock_qty'] > 3 ? 'green' : 'red' ?>"><?= (int)$p['stock_qty'] ?></span></td>
    <td><?= $p['is_featured'] ? '⭐' : '' ?></td>
    <td class="actions">
      <a class="btn btn-outline btn-sm" href="product_form.php?id=<?= (int)$p['id'] ?>">Edit</a>
      <form method="post" data-confirm="Delete this product permanently?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="7">No products yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
