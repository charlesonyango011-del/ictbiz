<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();
$post = null;
if ($db) {
    $st = $db->prepare('SELECT p.*, c.title AS course_title, c.slug AS course_slug FROM posts p LEFT JOIN courses c ON c.id = p.course_id WHERE p.slug = ?');
    $st->execute([$_GET['slug'] ?? '']);
    $post = $st->fetch();
}
if (!$post) http_response_code(404);
$pageTitle = $post['title'] ?? 'Post not found';
require_once __DIR__ . '/includes/header.php';
if (!$post): ?>
  <section class="section"><div class="container center"><h1>Post not found</h1><a class="btn btn-primary" href="<?= BASE_URL ?>/blog.php">Back to tutorials</a></div></section>
<?php else: ?>
<section class="page-head"><div class="container"><h1><?= e($post['title']) ?></h1><p><?= e(date('j F Y', strtotime($post['published_at']))) ?></p></div></section>
<section class="section"><div class="container narrow prose">
  <?php if ($post['course_slug']): ?>
    <div class="notice-box">📘 This tutorial covers the unit <strong><?= e((string)$post['unit_title']) ?></strong> in
      <a href="<?= BASE_URL ?>/course.php?slug=<?= urlencode($post['course_slug']) ?>"><strong><?= e($post['course_title']) ?></strong></a>.</div>
  <?php endif; ?>
  <?php if ($post['image']): ?><img src="<?= BASE_URL ?>/uploads/<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" style="border-radius:12px;margin-bottom:1.5rem"><?php endif; ?>
  <?= nl2br(e($post['body'])) ?>
  <p style="margin-top:2rem" class="actions">
    <a class="btn btn-outline" href="<?= BASE_URL ?>/blog.php">← All tutorials</a>
    <?php if ($post['course_slug']): ?><a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">Register for the course</a><?php endif; ?>
    <a class="btn btn-outline" href="<?= BASE_URL ?>/software.php">Free software</a>
  </p>
</div></section>
<?php endif;
require_once __DIR__ . '/includes/footer.php'; ?>
