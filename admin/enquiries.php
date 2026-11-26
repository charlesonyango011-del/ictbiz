<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$filter = in_array($_GET['f'] ?? '', ['new', 'read', 'replied'], true) ? $_GET['f'] : '';
$back = 'enquiries.php' . ($filter ? '?f=' . $filter : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    if (post('action') === 'delete') {
        $db->prepare('DELETE FROM enquiries WHERE id = ?')->execute([$id]);
        flash('Enquiry deleted.');
    } elseif (in_array(post('status'), ['new', 'read', 'replied'], true)) {
        $db->prepare('UPDATE enquiries SET status = ? WHERE id = ?')->execute([post('status'), $id]);
        flash('Status updated.');
    }
    redirect($back);
}

$counts = ['new' => 0, 'read' => 0, 'replied' => 0];
foreach ($db->query('SELECT status, COUNT(*) AS n FROM enquiries GROUP BY status')->fetchAll() as $r) $counts[$r['status']] = (int)$r['n'];

$sql = 'SELECT * FROM enquiries' . ($filter ? ' WHERE status = ?' : '') . ' ORDER BY created_at DESC LIMIT 200';
$st = $db->prepare($sql);
$st->execute($filter ? [$filter] : []);
$rows = $st->fetchAll();

$adminPage = 'enquiries';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Enquiries</h1></div>
<div class="tabs">
  <a class="<?= $filter === '' ? 'on' : '' ?>" href="enquiries.php">All (<?= array_sum($counts) ?>)</a>
  <a class="<?= $filter === 'new' ? 'on' : '' ?>" href="enquiries.php?f=new">New (<?= $counts['new'] ?>)</a>
  <a class="<?= $filter === 'read' ? 'on' : '' ?>" href="enquiries.php?f=read">Read (<?= $counts['read'] ?>)</a>
  <a class="<?= $filter === 'replied' ? 'on' : '' ?>" href="enquiries.php?f=replied">Replied (<?= $counts['replied'] ?>)</a>
</div>
<div class="table-wrap"><table class="table">
  <tr><th>From</th><th>Contact</th><th>Message</th><th>Status</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr class="<?= $r['status'] === 'new' ? 'row-new' : '' ?>">
    <td><strong><?= e($r['name']) ?></strong><?php if ($r['status'] === 'new'): ?> <span class="badge red">NEW</span><?php endif; ?><br><small><?= e($r['created_at']) ?></small></td>
    <td>
      <?php if ($r['email']): ?><a href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Re: ' . ($r['subject'] ?: 'Your enquiry')) ?>">✉️ <?= e($r['email']) ?></a><br><?php endif; ?>
      <?php if ($r['phone']): ?><a target="_blank" rel="noopener" href="https://wa.me/<?= e($r['phone']) ?>">💬 <?= e($r['phone']) ?></a><?php endif; ?>
    </td>
    <td><strong><?= e($r['subject'] ?: '(no subject)') ?></strong><details><summary>Read message</summary><?= nl2br(e($r['message'])) ?></details></td>
    <td>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <select name="status" onchange="this.form.submit()"><?php foreach (['new', 'read', 'replied'] as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
      </form>
    </td>
    <td><form method="post" data-confirm="Delete this enquiry?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5">No enquiries here yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>