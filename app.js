// Modal
function openModal(id) {
  document.getElementById(id).classList.add('open');
  const ovl = document.getElementById('overlay' + id.replace('modal',''));
  if (ovl) ovl.classList.add('open');
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
  const ovl = document.getElementById('overlay' + id.replace('modal',''));
  if (ovl) ovl.classList.remove('open');
}

// Toast
function showToast(msg) {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

// Auto-hide flash after 4s
document.addEventListener('DOMContentLoaded', () => {
  const flash = document.querySelector('.flash');
  if (flash) setTimeout(() => flash.style.display = 'none', 4000);
});
