<?php
$pageTitle = 'ICT Services';
require_once __DIR__ . '/includes/header.php';
$db = getDB();
$services = $db ? $db->query('SELECT * FROM services ORDER BY id')->fetchAll() : [];
?>
<section class="page-head"><div class="container"><h1>ICT Services</h1><p>Professional help for individuals and businesses.</p></div></section>
<section class="section"><div class="container">
  <?php if (!$services): ?><p class="notice">No services listed yet.</p><?php else: ?>
  <div class="grid grid-3">
    <?php foreach ($services as $s): ?>
      <article class="tile">
        <span><?= e($s['icon']) ?></span>
        <h3><?= e($s['title']) ?></h3>
        <p><?= e($s['description']) ?></p>
        <?php if ($s['price_from'] !== null): ?><p class="price">From <?= formatPrice($s['price_from']) ?></p><?php endif; ?>
        <a class="btn btn-whatsapp" target="_blank" rel="noopener" href="<?= e(whatsappLink('Hello, I need this service: ' . $s['title'])) ?>">Request on WhatsApp</a>
      </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
