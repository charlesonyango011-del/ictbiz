<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$stats = [
  'Products'            => 'SELECT COUNT(*) FROM products',
  'Low stock (<=3)'     => 'SELECT COUNT(*) FROM products WHERE stock_qty <= 3',
  'Courses'             => 'SELECT COUNT(*) FROM courses',
  'Software listings'   => 'SELECT COUNT(*) FROM software',
  'New enquiries'       => "SELECT COUNT(*) FROM enquiries WHERE status = 'new'",
  'Pending registrations' => "SELECT COUNT(*) FROM registrations WHERE status = 'pending'",
  'New orders'          => "SELECT COUNT(*) FROM orders WHERE order_status = 'new'",
];
foreach ($stats as $label => $sql) $stats[$label] = (int)$db->query($sql)->fetchColumn();
$recent = $db->query('SELECT id, name, subject, status, created_at FROM enquiries ORDER BY created_at DESC LIMIT 5')->fetchAll();

$adminPage = 'dashboard';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Welcome, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></h1></div>
<div class="stat-grid">
  <?php foreach ($stats as $label => $n): ?><div class="stat"><b><?= $n ?></b><?= e($label) ?></div><?php endforeach; ?>
</div>
<div class="admin-top"><h2>Latest enquiries</h2><a class="btn btn-outline btn-sm" href="enquiries.php">View all</a></div>
<div class="table-wrap"><table class="table">
  <tr><th>Name</th><th>Subject</th><th>Status</th><th>Date</th></tr>
  <?php foreach ($recent as $r): ?>
    <tr><td><?= e($r['name']) ?></td><td><?= e($r['subject'] ?: '-') ?></td><td><span class="badge <?= $r['status'] === 'new' ? 'red' : 'green' ?>"><?= e($r['status']) ?></span></td><td><?= e($r['created_at']) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$recent): ?><tr><td colspan="4">No enquiries yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
