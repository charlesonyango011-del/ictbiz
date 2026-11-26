<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();
$oid = (int)($_SESSION['last_order'] ?? 0);
$order = null;
if ($db && $oid) {
    $st = $db->prepare('SELECT * FROM orders WHERE id = ?');
    $st->execute([$oid]);
    $order = $st->fetch();
}
if (!$order) redirect(BASE_URL . '/shop.php');
if ($order['payment_status'] === 'paid' || !mpesa_enabled()) redirect(BASE_URL . '/order_success.php');

$amount = (int)ceil($order['total']);
$error = '';
$latestSql = 'SELECT *, TIMESTAMPDIFF(SECOND, created_at, NOW()) AS age FROM mpesa_payments WHERE order_id = ? ORDER BY id DESC LIMIT 1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $phone = post('phone');
    $st = $db->prepare($latestSql); $st->execute([$oid]); $last = $st->fetch();
    $st = $db->prepare('SELECT COUNT(*) FROM mpesa_payments WHERE order_id = ?'); $st->execute([$oid]); $tries = (int)$st->fetchColumn();

    if (!valid_phone($phone)) {
        $error = 'Enter a valid Safaricom number (e.g. 0712345678).';
    } elseif ($tries >= 5) {
        $error = 'Too many attempts for this order. Please contact us on WhatsApp.';
    } elseif ($last && $last['status'] === 'pending' && (int)$last['age'] < 60) {
        $error = 'A payment request was just sent. Please wait a minute before trying again.';
    } else {
        try {
            $r = mpesa_stk_push($oid, $amount, normalize_phone($phone));
            $db->prepare('INSERT INTO mpesa_payments (order_id, phone, amount, merchant_request_id, checkout_request_id) VALUES (?,?,?,?,?)')
               ->execute([$oid, normalize_phone($phone), $amount, $r['merchant'], $r['checkout']]);
            redirect(BASE_URL . '/pay.php');
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Could not record the payment request. Please try again.';
        }
    }
}
$st = $db->prepare($latestSql); $st->execute([$oid]); $last = $st->fetch();
$waiting = $last && $last['status'] === 'pending';
$pageTitle = 'Pay with M-Pesa';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Pay with M-Pesa</h1><p>Order #<?= (int)$order['id'] ?> · <?= formatPrice($amount) ?></p></div></section>
<section class="section"><div class="container narrow">
<?php if ($waiting): ?>
  <div class="side-box center" id="payWait" data-status-url="<?= BASE_URL ?>/pay_status.php" data-success-url="<?= BASE_URL ?>/order_success.php">
    <h2>📲 Check your phone</h2>
    <p>Enter your M-Pesa PIN on the prompt sent to <strong><?= e($last['phone']) ?></strong> to pay <strong><?= formatPrice($last['amount']) ?></strong>.</p>
    <p id="payMsg" class="meta">Waiting for confirmation…</p>
  </div>
<?php else: ?>
  <?php if ($last && in_array($last['status'], ['failed', 'cancelled'], true)): ?>
    <div class="alert alert-error"><?= $last['status'] === 'cancelled' ? 'You cancelled the payment.' : 'The payment did not go through.' ?> <?= e($last['result_desc'] ?? '') ?> You can try again.</div>
  <?php endif; ?>
  <form class="form" method="post" novalidate>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <div><label>M-Pesa phone number</label>
      <input type="tel" name="phone" placeholder="0712345678" value="<?= e($_POST['phone'] ?? $order['phone']) ?>" required>
      <small>You will get a PIN prompt on this phone. The amount is <?= formatPrice($amount) ?>.</small></div>
    <button class="btn btn-primary">Send payment request</button>
    <a class="btn btn-outline" style="text-align:center" href="<?= BASE_URL ?>/order_success.php">Pay later / use another method</a>
  </form>
<?php endif; ?>
</div></section>
<script src="<?= BASE_URL ?>/assets/js/pay.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
