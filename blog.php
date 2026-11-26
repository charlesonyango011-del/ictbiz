<?php
$pageTitle = 'Tutorials and Blog';
require_once __DIR__ . '/includes/header.php';
$db = getDB();
$q = trim($_GET['q'] ?? '');
$course = (int)($_GET['course'] ?? 0);
$posts = []; $courses = [];
if ($db) {
    $courses = $db->query('SELECT DISTINCT c.id, c.title FROM courses c JOIN posts p ON p.course_id = c.id ORDER BY c.title')->fetchAll();
    $sql = 'SELECT title, slug, excerpt, image, published_at, unit_title FROM posts WHERE 1=1';
    $params = [];
    if ($q !== '')  { $sql .= ' AND (title LIKE ? OR excerpt LIKE ? OR unit_title LIKE ?)'; array_push($params, "%$q%", "%$q%", "%$q%"); }
    if ($course)    { $sql .= ' AND course_id = ?'; $params[] = $course; }
    $st = $db->prepare($sql . ' ORDER BY (course_id IS NULL), id ASC LIMIT 60');
    $st->execute($params);
    $posts = $st->fetchAll();
}
?>
<section class="page-head"><div class="container"><h1>Tutorials &amp; Blog</h1><p>Short, practical guides for every ICT Level 6 unit, plus general ICT tips.</p></div></section>
<section class="section"><div class="container">
  <form class="filters" method="get">
    <input type="search" name="q" placeholder="Search tutorials or units..." value="<?= e($q) ?>">
    <select name="course" data-autosubmit>
      <option value="0">All tutorials</option>
      <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $course === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Search</button>
  </form>
  <?php if (!$posts): ?><p class="notice">No posts found.</p><?php else: ?>
  <div class="grid grid-3">
    <?php foreach ($posts as $p): ?>
      <article class="card blog-card">
        <div class="card-img"><?php if ($p['image']): ?><img src="<?= BASE_URL ?>/uploads/<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"><?php else: ?><span class="placeholder"><?= $p['unit_title'] ? '📘' : '📝' ?></span><?php endif; ?></div>
        <div class="card-body">
          <?php if ($p['unit_title']): ?><span class="badge">Unit: <?= e($p['unit_title']) ?></span><?php else: ?><small><?= e(date('j M Y', strtotime($p['published_at']))) ?></small><?php endif; ?>
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['excerpt']) ?></p>
          <a class="btn btn-primary" href="<?= BASE_URL ?>/post.php?slug=<?= urlencode($p['slug']) ?>">Read tutorial</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
