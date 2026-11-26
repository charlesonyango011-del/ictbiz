<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

// Fetch featured products (prepared statement pattern)
$products = [];
$db = getDB();
if ($db) {
    $stmt = $db->prepare(
        'SELECT p.id, p.name, p.price, p.stock_qty, p.image, c.name AS category
         FROM products p JOIN categories c ON c.id = p.category_id
         WHERE p.is_featured = 1
         ORDER BY p.created_at DESC LIMIT 4'
    );
    $stmt->execute();
    $products = $stmt->fetchAll();
}
?>

<section class="hero">
  <div class="container">
    <!-- EDIT: your main headline and intro sentence -->
    <h1>Technology Products, ICT Training &amp; IT Services</h1>
    <p>Shop quality computer products, enrol in ICT Level 6 training, and get reliable software and IT support.</p>
    <div class="hero-buttons">
      <a href="<?= BASE_URL ?>/shop.php" class="btn btn-primary">Shop Now</a>
      <a href="<?= BASE_URL ?>/courses.php" class="btn btn-light">View Courses</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-4">
    <a class="tile" href="<?= BASE_URL ?>/shop.php"><span>🛒</span><h3>Online Shop</h3><p>Computers &amp; accessories</p></a>
    <a class="tile" href="<?= BASE_URL ?>/courses.php"><span>🎓</span><h3>ICT Level 6</h3><p>Courses &amp; registration</p></a>
    <a class="tile" href="<?= BASE_URL ?>/software.php"><span>💿</span><h3>Software</h3><p>Official downloads</p></a>
    <a class="tile" href="<?= BASE_URL ?>/services.php"><span>🛠️</span><h3>ICT Services</h3><p>Web, repair, networking</p></a>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <h2 class="section-title">Featured Products</h2>
    <?php if (!$db): ?>
      <p class="notice">Products are temporarily unavailable. Please try again shortly.</p>
    <?php elseif (!$products): ?>
      <p class="notice">No featured products yet. Check back soon!</p>
    <?php else: ?>
      <div class="grid grid-4">
        <?php foreach ($products as $p): ?>
          <article class="card">
            <div class="card-img">
              <?php if ($p['image']): ?>
                <img src="<?= BASE_URL ?>/uploads/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
              <?php else: ?>
                <span class="placeholder">📦</span>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <small><?= e($p['category']) ?></small>
              <h3><?= e($p['name']) ?></h3>
              <p class="price"><?= formatPrice($p['price']) ?></p>
              <p class="stock <?= $p['stock_qty'] > 0 ? 'in' : 'out' ?>">
                <?= $p['stock_qty'] > 0 ? 'In stock (' . (int)$p['stock_qty'] . ')' : 'Out of stock' ?>
              </p>
              <a class="btn btn-whatsapp" target="_blank" rel="noopener"
                 href="<?= e(whatsappLink('Hello, I want to order: ' . $p['name'] . ' (' . formatPrice($p['price']) . ')')) ?>">
                Order on WhatsApp
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <p class="center"><a href="<?= BASE_URL ?>/shop.php" class="btn btn-primary">See All Products</a></p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section-title">Why Choose Us</h2>
    <!-- EDIT: your three real selling points -->
    <div class="grid grid-3">
      <div class="feature"><h3>✅ Practical Training</h3><p>Hands-on ICT learning with real projects.</p></div>
      <div class="feature"><h3>✅ Genuine Products</h3><p>Quality items with honest advice.</p></div>
      <div class="feature"><h3>✅ Legal Software Only</h3><p>We link only to official vendor downloads.</p></div>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container">
    <h2>Have a question? Talk to us today.</h2>
    <a class="btn btn-whatsapp" target="_blank" rel="noopener"
       href="<?= e(whatsappLink('Hello, I would like to make an enquiry.')) ?>">Chat on WhatsApp</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
