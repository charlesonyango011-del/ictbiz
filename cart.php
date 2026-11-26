<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();

// ---- Handle add / update / remove BEFORE any HTML is sent ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = post('action');
    $pid = (int)post('product_id');
    if (!$db) { flash('Service unavailable. Try again later.', 'error'); redirect(BASE_URL . '/cart.php'); }

    if ($action === 'add') {
        $st = $db->prepare('SELECT stock_qty FROM products WHERE id = ?');
        $st->execute([$pid]);
        $stock = $st->fetchColumn();
        if ($stock === false) {
            flash('Product not found.', 'error');
        } else {
            $have = (int)($_SESSION['cart'][$pid] ?? 0);
            if ($have + 1 > (int)$stock) flash('Sorry, no more stock available.', 'error');
            else { $_SESSION['cart'][$pid] = $have + 1; flash('Added to cart.'); }
        }
    } elseif ($action === 'update') {
        $q = (int)post('qty');
        if ($q < 1) unset($_SESSION['cart'][$pid]); else $_SESSION['cart'][$pid] = min($q, 99);
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$pid]);
    }
    redirect(BASE_URL . '/cart.php');
}

$pageTitle = 'Your Cart';
require_once __DIR__ . '/includes/header.php';
$lines = $db ? cart_lines($db) : [];
$total = array_sum(array_column($lines, 'line'));
$msg = "Hello, I want to order:\n";
foreach ($lines as $l) $msg .= "- {$l['qty']} x {$l['name']} (" . formatPrice($l['line']) . ")\n";
$msg .= 'Total: ' . formatPrice($total);
?>
<section class="page-head"><div class="container"><h1>Your Cart</h1></div></section>
<section class="section"><div class="container">
<?php if (!$lines): ?>
  <p class="notice">Your cart is empty.</p>
  <p class="center"><a class="btn btn-primary" href="<?= BASE_URL ?>/shop.php">Go to Shop</a></p>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr>
    <?php foreach ($lines as $l): ?>
    <tr>
      <td><?= e($l['name']) ?></td>
      <td><?= formatPrice($l['price']) ?></td>
      <td>
        <form method="post" class="actions">
          <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int)$l['id'] ?>">
          <input class="qty" type="number" name="qty" min="0" max="<?= (int)$l['stock_qty'] ?>" value="<?= (int)$l['qty'] ?>">
          <button class="btn btn-outline btn-sm">Update</button>
        </form>
      </td>
      <td><?= formatPrice($l['line']) ?></td>
      <td>
        <form method="post">
          <?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$l['id'] ?>">
          <button class="btn btn-danger btn-sm">Remove</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <p class="cart-total">Total: <?= formatPrice($total) ?></p>
  <div class="actions" style="justify-content:flex-end">
    <a class="btn btn-whatsapp" style="width:auto" target="_blank" rel="noopener" href="<?= e(whatsappLink($msg)) ?>">Order via WhatsApp</a>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/checkout.php">Checkout</a>
  </div>
<?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
