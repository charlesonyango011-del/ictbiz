<?php
// Safaricom calls this URL with the payment result. Needs a PUBLIC https address.
// (File is named pay_callback.php on purpose: Safaricom may reject URLs containing "mpesa".)
require_once __DIR__ . '/includes/init.php';
header('Content-Type: application/json');

// Shared secret in the URL: stops random people from faking "payment successful" messages.
if (!defined('MPESA_CALLBACK_SECRET') || !hash_equals(MPESA_CALLBACK_SECRET, (string)($_GET['key'] ?? ''))) {
    http_response_code(403);
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Forbidden']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$cb = $data['Body']['stkCallback'] ?? null;

if ($cb && !empty($cb['CheckoutRequestID']) && ($db = getDB())) {
    $receipt = null; $amount = null;
    foreach (($cb['CallbackMetadata']['Item'] ?? []) as $item) {
        if (($item['Name'] ?? '') === 'MpesaReceiptNumber' && preg_match('/^[A-Z0-9]{8,12}$/', (string)($item['Value'] ?? ''))) $receipt = (string)$item['Value'];
        if (($item['Name'] ?? '') === 'Amount') $amount = (float)$item['Value'];
    }
    try {
        mpesa_apply_result($db, (string)$cb['CheckoutRequestID'], (int)($cb['ResultCode'] ?? 1), (string)($cb['ResultDesc'] ?? ''), $receipt, $amount);
    } catch (Throwable $e) {
        error_log('M-Pesa callback error: ' . $e->getMessage());
    }
}
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);   // always acknowledge
