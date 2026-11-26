<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="container">
  <h1>About <?= e(SITE_NAME) ?></h1>
  <p>Technology products, ICT training and IT services you can trust.</p>
</div></section>

<section class="section"><div class="container narrow prose">
  <h2>Who we are</h2>
  <!-- EDIT THIS TEXT: write your real story, years of experience and qualifications -->
  <p><?= e(SITE_NAME) ?> sells quality computer products, offers practical ICT training, and provides professional IT services to individuals, students and businesses.</p>

  <h2>What we do</h2>
  <ul class="check-list">
    <li>Sell computers, accessories and networking equipment.</li>
    <li>Train students in ICT Level 6 and related courses.</li>
    <li>Guide customers to legal, official software downloads.</li>
    <li>Build websites, repair computers and set up networks.</li>
  </ul>

  <h2>Our promise</h2>
  <p>We are honest about our training: every course page states clearly whether it is delivered by us directly or through an accredited institution. We only link to official software vendors and never provide pirated software.</p>

  <p><a class="btn btn-primary" href="<?= BASE_URL ?>/contact.php">Contact us</a></p>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
