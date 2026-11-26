<?php
require_once __DIR__ . '/includes/init.php';
$id = (int)($_SESSION['last_order'] ?? 0);
$db = getDB();
$order = null;
if ($id && $db) {
    $st = $db->prepare('SELECT * FROM orders WHERE id = ?');
    $st->execute([$id]);
    $order = $st->fetch();
}
if (!$order) redirect(BASE_URL . '/shop.php');
$pageTitle = 'Order Received';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section"><div class="container narrow center">
  <h1>✅ Thank you, <?= e($order['customer_name']) ?>!</h1>
  <p>Your order <strong>#<?= (int)$order['id'] ?></strong> (<?= formatPrice($order['total']) ?>) has been received. We will contact you on <?= e($order['phone']) ?> to confirm.</p>
  <?php if ($order['payment_status'] === 'paid'): ?>
    <div class="alert alert-success">✅ Payment received via M-Pesa. Thank you!</div>
  <?php elseif ($order['payment_method'] === 'mpesa' && mpesa_enabled()): ?>
    <div class="notice-box">Payment not completed yet. <a href="<?= BASE_URL ?>/pay.php"><strong>Pay now with M-Pesa</strong></a></div>
  <?php endif; ?>
  <p>
    <a class="btn btn-whatsapp" style="width:auto" target="_blank" rel="noopener"
       href="<?= e(whatsappLink('Hello, I have placed order #' . $order['id'] . ' on your website.')) ?>">Message us on WhatsApp</a>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/shop.php">Continue shopping</a>
  </p>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
