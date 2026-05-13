/* admin.js — Panel de administración */
'use strict';

// Sidebar toggle en móvil
(function() {
  const topbar = document.querySelector('.admin-topbar');
  if (!topbar) return;

  const btn = document.createElement('button');
  btn.innerHTML = '☰';
  btn.style.cssText = 'background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--azul-oscuro);margin-right:1rem;';
  btn.setAttribute('aria-label', 'Abrir menú lateral');
  topbar.insertBefore(btn, topbar.firstChild);

  const sidebar = document.getElementById('sidebar');
  btn.addEventListener('click', () => {
    sidebar.classList.toggle('abierto');
  });

  // Cierra al hacer clic fuera en móvil
  document.addEventListener('click', e => {
    if (window.innerWidth < 768 &&
        !sidebar.contains(e.target) &&
        e.target !== btn) {
      sidebar.classList.remove('abierto');
    }
  });
})();

// Auto-cierre alertas
document.querySelectorAll('.alerta[data-auto-close]').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity 0.4s ease';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 400);
  }, 4000);
});

// Confirmaciones
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm || '¿Confirmar acción?')) e.preventDefault();
  });
});

// Preview imagen
const imgInput   = document.getElementById('input-imagen');
const imgPreview = document.getElementById('preview-imagen');
if (imgInput && imgPreview) {
  imgInput.addEventListener('change', () => {
    const file = imgInput.files[0];
    if (!file) { imgPreview.style.display = 'none'; return; }
    const reader = new FileReader();
    reader.onload = e => { imgPreview.src = e.target.result; imgPreview.style.display = 'block'; };
    reader.readAsDataURL(file);
  });
}
