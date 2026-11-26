<?php
// Polled by pay.js every few seconds. Returns {"status": "..."} for this visitor's latest order.
require_once __DIR__ . '/includes/init.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');

$db = getDB();
$oid = (int)($_SESSION['last_order'] ?? 0);
if (!$db || !$oid) { echo json_encode(['status' => 'none']); exit; }

$sql = 'SELECT *, TIMESTAMPDIFF(SECOND, created_at, NOW()) AS age FROM mpesa_payments WHERE order_id = ? ORDER BY id DESC LIMIT 1';
$st = $db->prepare($sql); $st->execute([$oid]); $p = $st->fetch();
if (!$p) { echo json_encode(['status' => 'none']); exit; }

if ($p['status'] === 'pending') {
    // Fallback for when the callback cannot reach us (e.g. localhost): ask Safaricom directly, at most every 5s.
    if ((int)$p['age'] >= 10 && ($_SESSION['pay_q'] ?? 0) <= time() - 5) {
        $_SESSION['pay_q'] = time();
        try {
            $r = mpesa_stk_query($p['checkout_request_id']);
            if ($r) mpesa_apply_result($db, $p['checkout_request_id'], $r['code'], $r['desc'], null, null);
        } catch (Throwable $e) { error_log('STK query failed: ' . $e->getMessage()); }
    }
    if ((int)$p['age'] > 240) mpesa_apply_result($db, $p['checkout_request_id'], 1037, 'Request timed out.', null, null);
    $st->execute([$oid]); $p = $st->fetch();
}
echo json_encode(['status' => $p['status']]);
