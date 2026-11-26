<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    $ps = post('payment_status'); $os = post('order_status');
    $st = $db->prepare('SELECT order_status FROM orders WHERE id = ?');
    $st->execute([$id]);
    $old = $st->fetchColumn();

    if ($old === false) {
        flash('Order not found.', 'error');
    } elseif ($old === 'cancelled') {
        flash('Cancelled orders are locked.', 'error');
    } elseif (!in_array($ps, ['unpaid', 'paid'], true) || !in_array($os, ['new', 'processing', 'delivered', 'cancelled'], true)) {
        flash('Invalid status.', 'error');
    } else {
        $db->beginTransaction();
        $db->prepare('UPDATE orders SET payment_status = ?, order_status = ? WHERE id = ?')->execute([$ps, $os, $id]);
        if ($os === 'cancelled') {                       // put the stock back
            $items = $db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ?');
            $items->execute([$id]);
            $back = $db->prepare('UPDATE products SET stock_qty = stock_qty + ? WHERE id = ?');
            foreach ($items->fetchAll() as $it) $back->execute([$it['quantity'], $it['product_id']]);
        }
        $db->commit();
        flash('Order updated.');
    }
    redirect('orders.php?view=' . $id);
}

$view = (int)($_GET['view'] ?? 0);
$order = null; $items = []; $pays = [];
if ($view) {
    $st = $db->prepare('SELECT * FROM orders WHERE id = ?');
    $st->execute([$view]);
    $order = $st->fetch();
    if ($order) {
        $st = $db->prepare('SELECT * FROM order_items WHERE order_id = ?');
        $st->execute([$view]);
        $items = $st->fetchAll();
        $st = $db->prepare('SELECT * FROM mpesa_payments WHERE order_id = ? ORDER BY id DESC');
        $st->execute([$view]);
        $pays = $st->fetchAll();
    }
}
$rows = $db->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 200')->fetchAll();
$adminPage = 'orders';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1>Orders</h1></div>

<?php if ($order): ?>
<div class="side-box" style="margin-bottom:1.5rem">
  <h3>Order #<?= (int)$order['id'] ?> — <?= formatPrice($order['total']) ?></h3>
  <p><strong><?= e($order['customer_name']) ?></strong> · <a target="_blank" rel="noopener" href="https://wa.me/<?= e($order['phone']) ?>"><?= e($order['phone']) ?> 💬</a> · <?= e($order['email'] ?: 'no email') ?></p>
  <p>📍 <?= e($order['address']) ?> · Payment: <?= e($order['payment_method']) ?> · <?= e($order['created_at']) ?></p>
  <?php foreach ($items as $it): ?><p>• <?= (int)$it['quantity'] ?> × <?= e($it['product_name']) ?> @ <?= formatPrice($it['unit_price']) ?></p><?php endforeach; ?>
  <?php if ($pays): ?><h4 style="margin-top:1rem">M-Pesa attempts</h4>
    <?php foreach ($pays as $mp): ?><p><span class="badge <?= $mp['status'] === 'success' ? 'green' : ($mp['status'] === 'pending' ? 'amber' : 'red') ?>"><?= e($mp['status']) ?></span> <?= e($mp['phone']) ?> · KES <?= (int)$mp['amount'] ?> · Receipt: <?= e($mp['receipt'] ?: 'not received yet') ?> <small><?= e($mp['result_desc'] ?: '') ?></small></p><?php endforeach; ?>
  <?php endif; ?>
  <form method="post" class="actions" style="margin-top:1rem">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
    <select name="payment_status"><?php foreach (['unpaid', 'paid'] as $s): ?><option <?= $order['payment_status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
    <select name="order_status"><?php foreach (['new', 'processing', 'delivered', 'cancelled'] as $s): ?><option <?= $order['order_status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
    <button class="btn btn-primary btn-sm" <?= $order['order_status'] === 'cancelled' ? 'disabled' : '' ?>>Update</button>
  </form>
  <small>Setting an order to "cancelled" returns its items to stock.</small>
</div>
<?php endif; ?>

<div class="table-wrap"><table class="table">
  <tr><th>#</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr>
  <?php foreach ($rows as $o): ?>
  <tr><td><?= (int)$o['id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= formatPrice($o['total']) ?></td>
    <td><span class="badge <?= $o['payment_status'] === 'paid' ? 'green' : 'amber' ?>"><?= e($o['payment_status']) ?></span></td>
    <td><span class="badge"><?= e($o['order_status']) ?></span></td><td><?= e($o['created_at']) ?></td>
    <td><a class="btn btn-outline btn-sm" href="orders.php?view=<?= (int)$o['id'] ?>">View</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="7">No orders yet.</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__ . '/_footer.php'; ?>
