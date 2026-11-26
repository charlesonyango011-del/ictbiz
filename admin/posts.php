<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    $st = $db->prepare('SELECT image FROM posts WHERE id = ?');
    $st->execute([$id]);
    $img = $st->fetchColumn();
    $db->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
    delete_file($img ?: null);
    flash('Post deleted.');
    redirect('posts.php');
}
$rows = $db->query('SELECT id, title, published_at FROM posts ORDER BY published_at DESC')->fetchAll();
$adminPage = 'posts';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Tutorials / Blog posts</h1><a class="btn btn-primary" href="post_form.php">+ New post</a></div>
<div class="table-wrap"><table class="table">
  <tr><th>Title</th><th>Published</th><th></th></tr>
  <?php foreach ($rows as $p): ?>
  <tr><td><?= e($p['title']) ?></td><td><?= e($p['published_at']) ?></td>
    <td class="actions"><a class="btn btn-outline btn-sm" href="post_form.php?id=<?= (int)$p['id'] ?>">Edit</a>
      <form method="post" data-confirm="Delete this post?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="3">No posts yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
