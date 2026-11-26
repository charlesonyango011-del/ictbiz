<?php
$pageTitle = 'Shop';
require_once __DIR__ . '/includes/header.php';

$q   = trim($_GET['q'] ?? '');
$cat = (int)($_GET['cat'] ?? 0);
$db  = getDB();
$products = []; $cats = [];

if ($db) {
    $cats = $db->query("SELECT id, name FROM categories WHERE type='product' ORDER BY name")->fetchAll();
    $sql = 'SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE 1=1';
    $params = [];
    if ($q !== '') { $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
    if ($cat)      { $sql .= ' AND p.category_id = ?'; $params[] = $cat; }
    $sql .= ' ORDER BY p.created_at DESC';
    $st = $db->prepare($sql);
    $st->execute($params);
    $products = $st->fetchAll();
}
?>
<section class="page-head"><div class="container">
  <h1>Online Shop</h1><p>Order online or chat with us on WhatsApp.</p>
</div></section>

<section class="section"><div class="container">
  <form class="filters" method="get">
    <input type="search" name="q" placeholder="Search products..." value="<?= e($q) ?>">
    <select name="cat" data-autosubmit>
      <option value="0">All categories</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Search</button>
  </form>

  <?php if (!$db): ?>
    <p class="notice">The shop is temporarily unavailable.</p>
  <?php elseif (!$products): ?>
    <p class="notice">No products found.</p>
  <?php else: ?>
    <div class="grid grid-4">
      <?php foreach ($products as $p): ?>
        <article class="card">
          <div class="card-img">
            <?php if ($p['image']): ?>
              <img src="<?= BASE_URL ?>/uploads/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
            <?php else: ?><span class="placeholder">📦</span><?php endif; ?>
          </div>
          <div class="card-body">
            <small><?= e($p['category']) ?></small>
            <h3><?= e($p['name']) ?></h3>
            <p><?= e(mb_strimwidth((string)$p['description'], 0, 90, '...')) ?></p>
            <p class="price"><?= formatPrice($p['price']) ?></p>
            <p class="stock <?= $p['stock_qty'] > 0 ? 'in' : 'out' ?>"><?= $p['stock_qty'] > 0 ? 'In stock (' . (int)$p['stock_qty'] . ')' : 'Out of stock' ?></p>
            <form method="post" action="<?= BASE_URL ?>/cart.php">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
              <button class="btn btn-cart" <?= $p['stock_qty'] < 1 ? 'disabled' : '' ?>>🛒 Add to Cart</button>
            </form>
            <a class="btn btn-whatsapp" target="_blank" rel="noopener"
               href="<?= e(whatsappLink('Hello, I want to order: ' . $p['name'] . ' (' . formatPrice($p['price']) . ')')) ?>">Order on WhatsApp</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
