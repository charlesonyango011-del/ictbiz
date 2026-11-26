<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();
$course = null; $units = []; $materials = []; $tutByUnit = [];
if ($db) {
    $st = $db->prepare('SELECT * FROM courses WHERE slug = ? AND is_active = 1');
    $st->execute([$_GET['slug'] ?? '']);
    $course = $st->fetch();
    if ($course) {
        $st = $db->prepare('SELECT unit_code, unit_title FROM course_units WHERE course_id = ? ORDER BY id');
        $st->execute([$course['id']]); $units = $st->fetchAll();
        $st = $db->prepare('SELECT title, file_path FROM course_materials WHERE course_id = ? AND is_public = 1 ORDER BY id');
        $st->execute([$course['id']]); $materials = $st->fetchAll();
        $st = $db->prepare('SELECT slug, unit_title FROM posts WHERE course_id = ? AND unit_title IS NOT NULL');
        $st->execute([$course['id']]);
        foreach ($st->fetchAll() as $t) $tutByUnit[$t['unit_title']] = $t['slug'];
    }
}
if (!$course) http_response_code(404);
$pageTitle = $course['title'] ?? 'Course not found';
require_once __DIR__ . '/includes/header.php';
if (!$course): ?>
  <section class="section"><div class="container center"><h1>Course not found</h1><a class="btn btn-primary" href="<?= BASE_URL ?>/courses.php">Back to courses</a></div></section>
<?php else: ?>
<section class="page-head"><div class="container"><h1><?= e($course['title']) ?></h1></div></section>
<section class="section"><div class="container detail-grid">
  <div class="prose">
    <div class="notice-box"><strong>Who provides this training?</strong><br><?= e(provider_label($course)) ?></div>
    <h2>About the course</h2>
    <p><?= nl2br(e($course['description'])) ?></p>

    <?php if ($course['objectives']): ?><h2>Learning objectives</h2>
      <ul class="check-list"><?php foreach (lines($course['objectives']) as $o): ?><li><?= e($o) ?></li><?php endforeach; ?></ul><?php endif; ?>

    <?php if ($units): ?><h2>Units</h2>
      <ul class="check-list"><?php foreach ($units as $u): ?><li><?= $u['unit_code'] ? '<strong>' . e($u['unit_code']) . '</strong> — ' : '' ?><?= e($u['unit_title']) ?><?php if (isset($tutByUnit[$u['unit_title']])): ?> — <a href="<?= BASE_URL ?>/post.php?slug=<?= urlencode($tutByUnit[$u['unit_title']]) ?>">📘 Read tutorial</a><?php endif; ?></li><?php endforeach; ?></ul><?php endif; ?>

    <?php if ($course['entry_requirements']): ?><h2>Entry requirements</h2>
      <ul class="check-list"><?php foreach (lines($course['entry_requirements']) as $o): ?><li><?= e($o) ?></li><?php endforeach; ?></ul><?php endif; ?>

    <?php if ($materials): ?><h2>Free notes and exercises</h2>
      <ul class="check-list"><?php foreach ($materials as $m): ?>
        <li><a href="<?= BASE_URL ?>/uploads/<?= e($m['file_path']) ?>" download>📄 <?= e($m['title']) ?></a></li>
      <?php endforeach; ?></ul><?php endif; ?>
  </div>

  <aside class="side-box">
    <p class="price"><?= $course['fee'] !== null ? formatPrice($course['fee']) : 'Contact us for fees' ?></p>
    <p>⏱ Duration: <strong><?= e($course['duration'] ?: 'Ask us') ?></strong></p>
    <p>🎯 Training options: <strong><?= e($course['training_mode'] ?: 'Ask us') ?></strong></p>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/register.php?course=<?= (int)$course['id'] ?>">Register now</a>
    <a class="btn btn-outline" href="<?= BASE_URL ?>/contact.php?subject=<?= urlencode('Enquiry: ' . $course['title']) ?>">Send an enquiry</a>
    <a class="btn btn-whatsapp" target="_blank" rel="noopener" href="<?= e(whatsappLink('Hello, I am interested in the course: ' . $course['title'])) ?>">Ask on WhatsApp</a>
  </aside>
</div></section>
<?php endif;
require_once __DIR__ . '/includes/footer.php'; ?>
