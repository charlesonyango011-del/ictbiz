<?php
// M-Pesa Express (STK Push) helper functions for Safaricom Daraja.
if (is_file(__DIR__ . '/../config/mpesa.php')) require_once __DIR__ . '/../config/mpesa.php';

const MPESA_BUSY_MSG = 'M-Pesa is temporarily unavailable. Please try again in a moment, or choose another payment method.';

function mpesa_enabled(): bool {
    return defined('MPESA_CONSUMER_KEY') && MPESA_CONSUMER_KEY !== '' && MPESA_CONSUMER_SECRET !== ''
        && MPESA_PASSKEY !== '' && MPESA_CALLBACK_BASE !== '';
}
function mpesa_base(): string {
    return MPESA_ENV === 'production' ? 'https://api.safaricom.co.ke' : 'https://sandbox.safaricom.co.ke';
}
function mpesa_callback_url(): string {
    return rtrim(MPESA_CALLBACK_BASE, '/') . BASE_URL . '/pay_callback.php?key=' . urlencode(MPESA_CALLBACK_SECRET);
}

// Low-level HTTPS call. Returns [httpCode, decodedJson]. SSL verification stays ON.
function mpesa_http(string $method, string $path, ?array $body, ?string $token, ?string $basicAuth = null): array {
    $ch = curl_init(mpesa_base() . $path);
    $headers = ['Content-Type: application/json'];
    if ($token) $headers[] = 'Authorization: Bearer ' . $token;
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_HTTPHEADER => $headers,
    ]);
    if ($basicAuth) curl_setopt($ch, CURLOPT_USERPWD, $basicAuth);
    if ($method === 'POST') { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body)); }
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($resp === false) {
        error_log('M-Pesa network error: ' . $err);          // never log keys or tokens
        throw new RuntimeException(MPESA_BUSY_MSG);
    }
    $data = json_decode($resp, true);
    return [$code, is_array($data) ? $data : []];
}

// Access token (valid ~1 hour), cached in this visitor's session.
function mpesa_token(): string {
    $c = $_SESSION['mpesa_tok'] ?? null;
    if ($c && $c['exp'] > time()) return $c['t'];
    [$code, $d] = mpesa_http('GET', '/oauth/v1/generate?grant_type=client_credentials', null, null, MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
    if ($code !== 200 || empty($d['access_token'])) {
        error_log('M-Pesa token request failed, HTTP ' . $code);
        throw new RuntimeException(MPESA_BUSY_MSG);
    }
    $_SESSION['mpesa_tok'] = ['t' => $d['access_token'], 'exp' => time() + 3000];
    return $d['access_token'];
}

function mpesa_password(string $ts): string {
    return base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $ts);
}

// Sends the PIN prompt to the customer's phone. $phone must be 2547XXXXXXXX.
function mpesa_stk_push(int $orderId, int $amount, string $phone): array {
    $ts = date('YmdHis');
    [$code, $d] = mpesa_http('POST', '/mpesa/stkpush/v1/processrequest', [
        'BusinessShortCode' => MPESA_SHORTCODE,
        'Password'          => mpesa_password($ts),
        'Timestamp'         => $ts,
        'TransactionType'   => MPESA_TXN_TYPE,
        'Amount'            => $amount,
        'PartyA'            => $phone,
        'PartyB'            => MPESA_PARTYB,
        'PhoneNumber'       => $phone,
        'CallBackURL'       => mpesa_callback_url(),
        'AccountReference'  => 'ORDER' . $orderId,
        'TransactionDesc'   => 'Shop order',
    ], mpesa_token());
    if (($d['ResponseCode'] ?? '') !== '0' || empty($d['CheckoutRequestID'])) {
        error_log('M-Pesa STK push rejected, HTTP ' . $code . ': ' . ($d['errorMessage'] ?? $d['ResponseDescription'] ?? 'unknown'));
        throw new RuntimeException('M-Pesa could not start the payment. Check your phone number and try again.');
    }
    return ['checkout' => $d['CheckoutRequestID'], 'merchant' => $d['MerchantRequestID'] ?? null];
}

// Asks Safaricom for the result. Returns ['code'=>int,'desc'=>string] or null if still processing.
function mpesa_stk_query(string $checkoutId): ?array {
    $ts = date('YmdHis');
    [, $d] = mpesa_http('POST', '/mpesa/stkpushquery/v1/query', [
        'BusinessShortCode' => MPESA_SHORTCODE,
        'Password'          => mpesa_password($ts),
        'Timestamp'         => $ts,
        'CheckoutRequestID' => $checkoutId,
    ], mpesa_token());
    if (!isset($d['ResultCode'])) return null;               // "still being processed"
    return ['code' => (int)$d['ResultCode'], 'desc' => (string)($d['ResultDesc'] ?? '')];
}

// Records a result (from the callback OR from a status query). Safe to call twice.
function mpesa_apply_result(PDO $db, string $checkoutId, int $code, string $desc, ?string $receipt, ?float $amount): void {
    $db->beginTransaction();
    try {
        $st = $db->prepare('SELECT * FROM mpesa_payments WHERE checkout_request_id = ? FOR UPDATE');
        $st->execute([$checkoutId]);
        $p = $st->fetch();
        if (!$p) { $db->rollBack(); return; }                // not one of ours: ignore

        if ($p['status'] !== 'pending') {                    // already settled: only fill in a missing receipt
            if ($p['status'] === 'success' && $code === 0 && !$p['receipt'] && $receipt) {
                $db->prepare('UPDATE mpesa_payments SET receipt = ? WHERE id = ?')->execute([$receipt, $p['id']]);
            }
            $db->commit();
            return;
        }
        $desc = mb_substr($desc, 0, 255);
        if ($code === 0 && $amount !== null && $amount + 0.001 < (int)$p['amount']) {
            $code = 2001; $desc = 'Amount paid did not match the order total.';   // never mark paid on a short payment
        }
        if ($code === 0) {
            $db->prepare("UPDATE mpesa_payments SET status='success', result_code=0, result_desc=?, receipt=? WHERE id=?")
               ->execute([$desc, $receipt, $p['id']]);
            $db->prepare("UPDATE orders SET payment_status='paid', payment_method='mpesa' WHERE id=?")->execute([$p['order_id']]);
        } else {
            $status = $code === 1032 ? 'cancelled' : 'failed';
            $db->prepare('UPDATE mpesa_payments SET status=?, result_code=?, result_desc=? WHERE id=?')
               ->execute([$status, $code, $desc, $p['id']]);
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}
