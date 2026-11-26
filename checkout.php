<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();
if (!$db) { flash('Service unavailable.', 'error'); redirect(BASE_URL . '/cart.php'); }
$lines = cart_lines($db);
if (!$lines) { flash('Your cart is empty.', 'error'); redirect(BASE_URL . '/cart.php'); }
$total = array_sum(array_column($lines, 'line'));

$errors = [];
$f = ['name' => '', 'phone' => '', 'email' => '', 'address' => '', 'payment' => 'cash_on_delivery'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = ['name' => post('name'), 'phone' => post('phone'), 'email' => post('email'), 'address' => post('address'), 'payment' => post('payment')];

    if (mb_strlen($f['name']) < 2 || mb_strlen($f['name']) > 100) $errors[] = 'Enter your full name.';
    if (!valid_phone($f['phone'])) $errors[] = 'Enter a valid Kenyan phone number (e.g. 0712345678).';
    if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email or leave it blank.';
    if (mb_strlen($f['address']) < 5 || mb_strlen($f['address']) > 255) $errors[] = 'Enter your delivery address or pickup location.';
    if (!in_array($f['payment'], ['cash_on_delivery', 'mpesa', 'whatsapp'], true)) $errors[] = 'Choose a payment method.';

    if (!$errors) {
        try {
            $db->beginTransaction();
            $st = $db->prepare('INSERT INTO orders (customer_name, phone, email, address, total, payment_method) VALUES (?,?,?,?,?,?)');
            $st->execute([$f['name'], normalize_phone($f['phone']), $f['email'] ?: null, $f['address'], $total, $f['payment']]);
            $orderId = (int)$db->lastInsertId();

            $item  = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (?,?,?,?,?)');
            $stock = $db->prepare('UPDATE products SET stock_qty = stock_qty - ? WHERE id = ? AND stock_qty >= ?');
            foreach ($lines as $l) {
                $stock->execute([$l['qty'], $l['id'], $l['qty']]);
                if ($stock->rowCount() !== 1) throw new RuntimeException('Sorry, "' . $l['name'] . '" just went out of stock.');
                $item->execute([$orderId, $l['id'], $l['name'], $l['price'], $l['qty']]);
            }
                        $db->commit();
            notify_admin('New order #' . $orderId, "Order #$orderId from {$f['name']} (" . normalize_phone($f['phone']) . ")\nTotal: " . formatPrice($total) . "\nPayment: {$f['payment']}\n\nOpen it in the admin panel:\n" . site_url('/admin/orders.php?view=' . $orderId));
            unset($_SESSION['cart']);
            $_SESSION['last_order'] = $orderId;
            redirect(BASE_URL . ($f['payment'] === 'mpesa' && mpesa_enabled() ? '/pay.php' : '/order_success.php'));
        } catch (RuntimeException $e) {
            if ($db->inTransaction()) $db->rollBack();
            $errors[] = $e->getMessage();
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Checkout error: ' . $e->getMessage());
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Checkout</h1></div></section>
<section class="section"><div class="container detail-grid">
  <form class="form" method="post" novalidate>
    <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?= csrf_field() ?>
    <div class="form-row">
      <div><label>Full name *</label><input type="text" name="name" maxlength="100" value="<?= e($f['name']) ?>" required></div>
      <div><label>Phone *</label><input type="tel" name="phone" placeholder="0712345678" value="<?= e($f['phone']) ?>" required></div>
    </div>
    <div><label>Email (optional)</label><input type="email" name="email" maxlength="150" value="<?= e($f['email']) ?>"></div>
    <div><label>Delivery address / pickup location *</label><input type="text" name="address" maxlength="255" value="<?= e($f['address']) ?>" required></div>
    <div><label>Payment method</label>
      <select name="payment">
        <option value="cash_on_delivery" <?= $f['payment'] === 'cash_on_delivery' ? 'selected' : '' ?>>Pay on delivery / pickup</option>
        <option value="mpesa" <?= $f['payment'] === 'mpesa' ? 'selected' : '' ?>><?= mpesa_enabled() ? 'M-Pesa - pay now (prompt on your phone)' : 'M-Pesa (we will send payment details)' ?></option>
        <option value="whatsapp" <?= $f['payment'] === 'whatsapp' ? 'selected' : '' ?>>Arrange via WhatsApp</option>
      </select>
    </div>
    <button class="btn btn-primary">Place Order</button>
  </form>

  <aside class="side-box">
    <h3>Order summary</h3>
    <?php foreach ($lines as $l): ?><p><?= (int)$l['qty'] ?> × <?= e($l['name']) ?> — <?= formatPrice($l['line']) ?></p><?php endforeach; ?>
    <p class="price">Total: <?= formatPrice($total) ?></p>
  </aside>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
