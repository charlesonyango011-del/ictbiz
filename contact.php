<?php
require_once __DIR__ . '/includes/init.php';
$db = getDB();
$errors = [];
$sent = $_SESSION['enquiry_sent'] ?? null;          // set after a successful send
unset($_SESSION['enquiry_sent']);
$f = ['name' => '', 'email' => '', 'phone' => '', 'subject' => trim($_GET['subject'] ?? ''), 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = ['name' => post('name'), 'email' => post('email'), 'phone' => post('phone'), 'subject' => post('subject'), 'message' => post('message')];
    if (post('hp_company') !== '') redirect(BASE_URL . '/index.php');              // spam trap (hidden field, bots fill it)
    if (time() - (int)($_SESSION['last_contact'] ?? 0) < 30) $errors[] = 'Please wait a moment before sending another message.';

    if (mb_strlen($f['name']) < 2 || mb_strlen($f['name']) > 100) $errors[] = 'Enter your name.';
    $emailOk = $f['email'] !== '' && filter_var($f['email'], FILTER_VALIDATE_EMAIL);
    $phoneOk = $f['phone'] !== '' && valid_phone($f['phone']);
    if (!$emailOk && !$phoneOk) $errors[] = 'Enter a valid email or phone number so we can reply.';
    if ($f['email'] !== '' && !$emailOk) $errors[] = 'The email address is not valid.';
    if ($f['phone'] !== '' && !$phoneOk) $errors[] = 'The phone number is not valid.';
    if (mb_strlen($f['subject']) > 150) $errors[] = 'Subject is too long.';
    if (mb_strlen($f['message']) < 10 || mb_strlen($f['message']) > 2000) $errors[] = 'Message must be 10 to 2000 characters.';
    if (!$errors && !$db) $errors[] = 'Our message system is temporarily unavailable. Please use WhatsApp instead.';

    if (!$errors) {
        try {
            $st = $db->prepare('INSERT INTO enquiries (name, email, phone, subject, message) VALUES (?,?,?,?,?)');
            $st->execute([$f['name'], $emailOk ? $f['email'] : null, $phoneOk ? normalize_phone($f['phone']) : null, $f['subject'] ?: null, $f['message']]);
            $newId = (int)$db->lastInsertId();
            $_SESSION['last_contact'] = time();
            $_SESSION['enquiry_sent'] = ['id' => $newId, 'name' => $f['name']];

            notify_admin('New website enquiry #' . $newId . ': ' . ($f['subject'] ?: '(no subject)'),
                "A new enquiry was received.\n\nName: {$f['name']}\nEmail: " . ($emailOk ? $f['email'] : '-') .
                "\nPhone: " . ($phoneOk ? normalize_phone($f['phone']) : '-') . "\nSubject: " . ($f['subject'] ?: '-') .
                "\n\nMessage:\n{$f['message']}\n\nOpen it in the admin panel:\n" . site_url('/admin/enquiries.php'),
                $emailOk ? $f['email'] : null);
            redirect(BASE_URL . '/contact.php');
        } catch (PDOException $e) {
            error_log('Enquiry save failed: ' . $e->getMessage());
            $errors[] = 'Could not send your message. Please try again or use WhatsApp.';
        }
    }
}
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Contact Us</h1><p>Questions about products, courses or services? Write to us.</p></div></section>
<section class="section"><div class="container">
<?php if ($sent): ?>
  <div class="success-card">
    <div class="big">✅</div>
    <h2>Thank you, <?= e($sent['name']) ?>!</h2>
    <p>Your enquiry <strong>#<?= (int)$sent['id'] ?></strong> has been received. We will reply as soon as possible.</p>
    <p class="meta">Need a faster answer? Chat with us on WhatsApp.</p>
    <p class="actions" style="justify-content:center;margin-top:1rem">
      <a class="btn btn-whatsapp" style="width:auto" target="_blank" rel="noopener"
         href="<?= e(whatsappLink('Hello, I just sent enquiry #' . $sent['id'] . ' on your website.')) ?>">Message us on WhatsApp</a>
      <a class="btn btn-outline" href="<?= BASE_URL ?>/contact.php">Send another message</a>
    </p>
  </div>
<?php else: ?>
  <div class="detail-grid">
    <form class="form" method="post" novalidate>
      <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <?= csrf_field() ?>
      <div class="hp" aria-hidden="true"><label>Leave this empty</label><input type="text" name="hp_company" tabindex="-1" autocomplete="off"></div>
      <div class="form-row">
        <div><label>Your name *</label><input type="text" name="name" maxlength="100" value="<?= e($f['name']) ?>" required></div>
        <div><label>Subject</label><input type="text" name="subject" maxlength="150" value="<?= e($f['subject']) ?>"></div>
      </div>
      <div class="form-row">
        <div><label>Email</label><input type="email" name="email" maxlength="150" value="<?= e($f['email']) ?>"></div>
        <div><label>Phone</label><input type="tel" name="phone" placeholder="0712345678" value="<?= e($f['phone']) ?>"></div>
      </div>
      <small>Give at least one: email or phone.</small>
      <div><label>Message *</label><textarea name="message" rows="6" maxlength="2000" required><?= e($f['message']) ?></textarea></div>
      <button class="btn btn-primary">Send Message</button>
    </form>

    <aside class="side-box">
      <h3>Reach us directly</h3>
      <p>📞 <?= e(CONTACT_PHONE) ?></p>
      <p>✉️ <?= e(CONTACT_EMAIL) ?></p>
      <p>📍 <?= e(CONTACT_LOCATION) ?></p>
      <p>🕒 <?= e(BUSINESS_HOURS) ?></p>
      <a class="btn btn-whatsapp" target="_blank" rel="noopener" href="<?= e(whatsappLink('Hello, I would like to make an enquiry.')) ?>">Chat on WhatsApp</a>
    </aside>
  </div>
<?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>