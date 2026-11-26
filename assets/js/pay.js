// Polls pay_status.php until the M-Pesa payment succeeds, fails or times out.
(function () {
  const box = document.getElementById('payWait');
  if (!box) return;
  const msg = document.getElementById('payMsg');
  let tries = 0;
  const timer = setInterval(async () => {
    tries++;
    try {
      const r = await fetch(box.dataset.statusUrl, { credentials: 'same-origin', cache: 'no-store' });
      const d = await r.json();
      if (d.status === 'success') {
        clearInterval(timer);
        msg.textContent = '✅ Payment received! Redirecting…';
        setTimeout(() => { location.href = box.dataset.successUrl; }, 800);
      } else if (d.status === 'failed' || d.status === 'cancelled') {
        clearInterval(timer);
        location.reload();               // shows the error and the retry form
      }
    } catch (e) { /* network blip: keep trying */ }
    if (tries > 45) {                    // about 3 minutes
      clearInterval(timer);
      msg.textContent = 'Still waiting. If you already paid, contact us on WhatsApp with your order number.';
    }
  }, 4000);
})();
