</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <h3><?= e(SITE_NAME) ?></h3>
      <!-- EDIT: a short description of your business -->
      <p>Products, ICT training, software guidance and professional IT services.</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <a href="<?= BASE_URL ?>/shop.php">Shop</a>
      <a href="<?= BASE_URL ?>/courses.php">ICT Courses</a>
      <a href="<?= BASE_URL ?>/software.php">Software</a>
      <a href="<?= BASE_URL ?>/contact.php">Contact</a>
    </div>
    <div>
      <h4>Contact</h4>
      <p>📞 <?= e(CONTACT_PHONE) ?></p>
      <p>✉️ <?= e(CONTACT_EMAIL) ?></p>
      <p>📍 <?= e(CONTACT_LOCATION) ?></p>
      <p>🕒 <?= e(BUSINESS_HOURS) ?></p>
    </div>
  </div>
  <div class="copyright">© <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</div>
</footer>

<a class="whatsapp-float" target="_blank" rel="noopener"
   href="<?= e(whatsappLink('Hello, I would like to make an enquiry.')) ?>">💬 WhatsApp</a>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script src="<?= BASE_URL ?>/assets/js/extra.js"></script>
</body>
</html>
