// Confirm before dangerous actions: <form data-confirm="Delete this?">
document.querySelectorAll('form[data-confirm]').forEach(f => {
  f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
});
// Auto-submit filter dropdowns
document.querySelectorAll('select[data-autosubmit]').forEach(s => {
  s.addEventListener('change', () => s.form.submit());
});
