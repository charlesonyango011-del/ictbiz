<?php
// Security, flash messages, validation, uploads and cart helpers.

const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const DOC_TYPES = [
    'application/pdf' => 'pdf',
    'application/zip' => 'zip',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
];

// ---- CSRF protection (stops other sites submitting forms for your users) ----
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid or expired form. Please go back, refresh the page and try again.');
    }
}

// ---- Flash messages (one-time notices after a redirect) ----
function flash(string $msg, string $type = 'success'): void {
    $_SESSION['flash'] = ['m' => $msg, 't' => $type];
}
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['t']) . '">' . e($f['m']) . '</div>';
    }
}

// ---- Small utilities ----
function post(string $key): string { return trim((string)($_POST[$key] ?? '')); }
function redirect(string $url) { header('Location: ' . $url); exit; }
function lines(string $text): array {
    return array_values(array_filter(array_map('trim', preg_split('/\R/', $text)), 'strlen'));
}
function slugify(string $t): string {
    return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $t), '-'));
}
function unique_slug(PDO $db, string $table, string $title, int $ignoreId = 0): string {
    $base = slugify($title) ?: 'item';
    $slug = $base; $i = 2;
    while (true) {
        $st = $db->prepare("SELECT COUNT(*) FROM `$table` WHERE slug = ? AND id <> ?");
        $st->execute([$slug, $ignoreId]);
        if (!$st->fetchColumn()) return $slug;
        $slug = $base . '-' . $i++;
    }
}

// ---- Kenyan phone numbers: 07xx, 01xx, +2547xx, 2547xx ----
function valid_phone(string $p): bool {
    return (bool)preg_match('/^(?:\+?254|0)[17]\d{8}$/', preg_replace('/[\s-]/', '', $p));
}
function normalize_phone(string $p): string {   // -> 2547XXXXXXXX
    $p = preg_replace('/[\s+-]/', '', $p);
    return str_starts_with($p, '0') ? '254' . substr($p, 1) : $p;
}

// ---- Admin session ----
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
    if (!is_admin()) redirect(BASE_URL . '/admin/login.php');
}

// ---- Safe file upload. Returns "folder/randomname.ext" or null if no file chosen ----
function upload_file(array $f, string $dir, array $types, int $max = 5242880): ?string {
    $err = $f['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) return null;
    if ($err !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed. Please try again.');
    if ($f['size'] > $max) throw new RuntimeException('File too large (max ' . round($max / 1048576) . 'MB).');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);   // real type, not the user's claim
    if (!isset($types[$mime])) throw new RuntimeException('That file type is not allowed.');
    $folder = __DIR__ . '/../uploads/' . $dir;
    if (!is_dir($folder)) mkdir($folder, 0755, true);
    $name = bin2hex(random_bytes(8)) . '.' . $types[$mime];       // random name, our extension
    if (!move_uploaded_file($f['tmp_name'], $folder . '/' . $name)) throw new RuntimeException('Could not save the file.');
    return $dir . '/' . $name;
}
function delete_file(?string $rel): void {
    if ($rel && preg_match('#^[a-z]+/[a-f0-9]+\.[a-z]+$#', $rel)) {
        $p = __DIR__ . '/../uploads/' . $rel;
        if (is_file($p)) unlink($p);
    }
}

// ---- Course provider wording (honesty about accreditation) ----
function provider_label(array $c): string {
    if (($c['provider_type'] ?? 'own') === 'accredited') {
        return 'Offered through an accredited institution: ' . ($c['accrediting_body'] ?: 'see details');
    }
    return 'Training delivered directly by ' . SITE_NAME . ' (not an accredited-institution programme)';
}

// ---- Cart: session holds [product_id => qty]; prices ALWAYS come from the database ----
function cart_lines(PDO $db): array {
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_map('intval', array_keys($cart));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = $db->prepare("SELECT id, name, price, stock_qty, image FROM products WHERE id IN ($in)");
    $st->execute($ids);
    $out = [];
    foreach ($st->fetchAll() as $p) {
        $q = min((int)$cart[$p['id']], (int)$p['stock_qty']);
        if ($q < 1) continue;
        $p['qty'] = $q;
        $p['line'] = $q * $p['price'];
        $out[] = $p;
    }
    return $out;
}

// ---- Full website address, e.g. http://localhost/ictbiz/admin/enquiries.php ----
function site_url(string $path = ''): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    return ($https ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_URL . $path;
}

// ---- Email alert to the site owner. Never stops the page if email is not set up ----
function notify_admin(string $subject, string $body, ?string $replyTo = null): void {
    $to = defined('NOTIFY_EMAIL') ? NOTIFY_EMAIL : (defined('CONTACT_EMAIL') ? CONTACT_EMAIL : '');
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return;
    $host = preg_replace('/:\d+$/', '', preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
    if (in_array($host, ['localhost', '127.0.0.1'], true) && !defined('MAIL_ON_LOCALHOST')) return;   // XAMPP has no mail server
    $from = defined('MAIL_FROM') ? MAIL_FROM : 'no-reply@' . $host;
    $subject = preg_replace('/[\r\n]+/', ' ', $subject);                                              // stop header injection
    $headers = 'From: ' . SITE_NAME . " <$from>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers .= "Reply-To: $replyTo\r\n";
    if (!@mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers)) {
        error_log('Email alert could not be sent (mail() not configured on this server).');
    }
}

// ---- Numbers for the red badges in the admin menu ----
function admin_counts(PDO $db): array {
    return [
        'enquiries'     => (int)$db->query("SELECT COUNT(*) FROM enquiries WHERE status = 'new'")->fetchColumn(),
        'registrations' => (int)$db->query("SELECT COUNT(*) FROM registrations WHERE status = 'pending'")->fetchColumn(),
        'orders'        => (int)$db->query("SELECT COUNT(*) FROM orders WHERE order_status = 'new'")->fetchColumn(),
    ];
}
