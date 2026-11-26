<?php
$pageTitle = 'ICT Level 6 Courses';
require_once __DIR__ . '/includes/header.php';
$db = getDB();
$courses = $db ? $db->query('SELECT id, title, slug, description, duration, fee, training_mode, provider_type, accrediting_body FROM courses WHERE is_active = 1 ORDER BY title')->fetchAll() : [];
?>
<section class="page-head"><div class="container">
  <h1>ICT Level 6 Courses</h1><p>Practical, career-focused ICT training.</p>
</div></section>
<section class="section"><div class="container">
  <?php if (!$courses): ?>
    <p class="notice">No courses are listed right now. Please check back soon.</p>
  <?php else: ?>
    <div class="grid grid-3">
      <?php foreach ($courses as $c): ?>
        <article class="card"><div class="card-body">
          <span class="badge <?= $c['provider_type'] === 'accredited' ? 'green' : 'amber' ?>"><?= $c['provider_type'] === 'accredited' ? 'Accredited institution' : 'Our own training' ?></span>
          <h3><?= e($c['title']) ?></h3>
          <p><?= e(mb_strimwidth((string)$c['description'], 0, 140, '...')) ?></p>
          <p class="meta">⏱ <?= e($c['duration'] ?: 'Ask us') ?> &nbsp;|&nbsp; 🎯 <?= e($c['training_mode'] ?: 'Ask us') ?></p>
          <p class="price"><?= $c['fee'] !== null ? formatPrice($c['fee']) : 'Contact us for fees' ?></p>
          <a class="btn btn-primary" href="<?= BASE_URL ?>/course.php?slug=<?= urlencode($c['slug']) ?>">View details</a>
        </div></article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
