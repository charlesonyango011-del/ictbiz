<?php
$pageTitle = 'Software and Downloads';
require_once __DIR__ . '/includes/header.php';
$cat = (int)($_GET['cat'] ?? 0);
$db = getDB();
$cats = []; $items = [];
if ($db) {
    $cats = $db->query("SELECT id, name FROM categories WHERE type='software' ORDER BY name")->fetchAll();
    $sql = 'SELECT s.*, c.name AS category FROM software s JOIN categories c ON c.id = s.category_id';
    $params = [];
    if ($cat) { $sql .= ' WHERE s.category_id = ?'; $params[] = $cat; }
    $st = $db->prepare($sql . ' ORDER BY c.name, s.name');
    $st->execute($params);
    foreach ($st->fetchAll() as $row) $items[$row['category']][] = $row;   // group by category
}
?>
<section class="page-head"><div class="container">
  <h1>Software and Downloads</h1>
  <p>Useful tools for learning and work. Every link goes to the official vendor website.</p>
</div></section>
<section class="section"><div class="container">
  <div class="notice-box">We never provide cracked or pirated software. Always download from the official site and follow its licence terms.</div>
  <form class="filters" method="get">
    <select name="cat" data-autosubmit>
      <option value="0">All categories</option>
      <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
    <noscript><button class="btn btn-primary">Filter</button></noscript>
  </form>

  <?php if (!$items): ?><p class="notice">No software listed yet.</p><?php endif; ?>
  <?php foreach ($items as $category => $list): ?>
    <h2 class="cat-title"><?= e($category) ?></h2>
    <div class="grid grid-3">
      <?php foreach ($list as $s): ?>
        <article class="card"><div class="card-body">
          <span class="badge <?= $s['is_free'] ? 'green' : 'amber' ?>"><?= $s['is_free'] ? 'Free' : 'Paid / licensed' ?></span>
          <h3><?= e($s['name']) ?></h3>
          <p><?= nl2br(e($s['description'])) ?></p>
          <?php if ($s['purpose']): ?><p class="meta"><strong>Used for:</strong> <?= e($s['purpose']) ?></p><?php endif; ?>
          <?php if ($s['system_requirements']): ?><p class="meta"><strong>Requirements:</strong> <?= nl2br(e($s['system_requirements'])) ?></p><?php endif; ?>
          <a class="btn btn-primary" href="<?= e($s['official_url']) ?>" target="_blank" rel="noopener noreferrer">Official website ↗</a>
        </div></article>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
