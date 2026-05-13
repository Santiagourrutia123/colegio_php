/* ============================================================
   main.js — I.E. Miguel Ángel Guerrero Garcés
   Slider, menú móvil, animaciones y utilidades
   ============================================================ */

'use strict';

/* ── Slider ──────────────────────────────────────────────────── */
(function initSlider() {
  const slides = document.querySelectorAll('.slide');
  const dots   = document.querySelectorAll('.dot');
  if (!slides.length) return;

  let actual   = 0;
  let timer    = null;
  const DELAY  = 5500;

  function irA(idx) {
    slides[actual].classList.remove('activo');
    dots[actual].classList.remove('activo');
    actual = (idx + slides.length) % slides.length;
    slides[actual].classList.add('activo');
    dots[actual].classList.add('activo');
    // Reinicia animación del contenido
    const contenido = slides[actual].querySelector('.slide-content');
    if (contenido) {
      contenido.style.animation = 'none';
      contenido.offsetHeight;   // reflow
      contenido.style.animation = '';
    }
  }

  function siguiente() { irA(actual + 1); }

  function arrancarTimer() {
    clearInterval(timer);
    timer = setInterval(siguiente, DELAY);
  }

  // Dots de navegación
  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      irA(i);
      arrancarTimer();
    });
  });

  // Swipe táctil
  let touchX = 0;
  const sliderWrap = document.querySelector('.slider-wrap');
  if (sliderWrap) {
    sliderWrap.addEventListener('touchstart', e => {
      touchX = e.touches[0].clientX;
    }, { passive: true });
    sliderWrap.addEventListener('touchend', e => {
      const diff = touchX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) {
        irA(diff > 0 ? actual + 1 : actual - 1);
        arrancarTimer();
      }
    }, { passive: true });
  }

  // Pausa al hover
  const hero = document.querySelector('.hero');
  if (hero) {
    hero.addEventListener('mouseenter', () => clearInterval(timer));
    hero.addEventListener('mouseleave', arrancarTimer);
  }

  arrancarTimer();
})();

/* ── Menú hamburger (móvil) ─────────────────────────────────── */
(function initHamburger() {
  const btn = document.getElementById('hamburger');
  const nav = document.getElementById('nav-menu');
  if (!btn || !nav) return;

  btn.addEventListener('click', () => {
    const abierto = nav.classList.toggle('abierto');
    btn.classList.toggle('abierto', abierto);
    btn.setAttribute('aria-expanded', String(abierto));
  });

  // Cierra al hacer clic fuera
  document.addEventListener('click', e => {
    if (!btn.contains(e.target) && !nav.contains(e.target)) {
      nav.classList.remove('abierto');
      btn.classList.remove('abierto');
      btn.setAttribute('aria-expanded', 'false');
    }
  });

  // Cierra al presionar Escape
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && nav.classList.contains('abierto')) {
      nav.classList.remove('abierto');
      btn.classList.remove('abierto');
      btn.setAttribute('aria-expanded', 'false');
      btn.focus();
    }
  });
})();

/* ── Animaciones de entrada con IntersectionObserver ────────── */
(function initAnimaciones() {
  if (!('IntersectionObserver' in window)) return;

  const elementos = document.querySelectorAll(
    '.card-noticia, .evento, .doc-item, .stat, .seccion-header'
  );

  const estilo = document.createElement('style');
  estilo.textContent = `
    .animar { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease, transform 0.5s ease; }
    .animar.visible { opacity: 1; transform: translateY(0); }
  `;
  document.head.appendChild(estilo);

  elementos.forEach((el, i) => {
    el.classList.add('animar');
    el.style.transitionDelay = (i % 4) * 80 + 'ms';
  });

  const obs = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  elementos.forEach(el => obs.observe(el));
})();

/* ── Confirmaciones de borrado ──────────────────────────────── */
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm || '¿Estás seguro?')) {
      e.preventDefault();
    }
  });
});

/* ── Vista previa de imagen antes de subir ──────────────────── */
(function initPreviewImagen() {
  const input   = document.getElementById('input-imagen');
  const preview = document.getElementById('preview-imagen');
  if (!input || !preview) return;

  input.addEventListener('change', () => {
    const file = input.files[0];
    if (!file) { preview.style.display = 'none'; return; }
    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });
})();

/* ── Auto-cierre de alertas ─────────────────────────────────── */
(function autoCloseAlertas() {
  document.querySelectorAll('.alerta[data-auto-close]').forEach(alerta => {
    setTimeout(() => {
      alerta.style.transition = 'opacity 0.5s ease';
      alerta.style.opacity    = '0';
      setTimeout(() => alerta.remove(), 500);
    }, 4000);
  });
})();

/* ── Contador animado (stats) ───────────────────────────────── */
(function initContadores() {
  const nums = document.querySelectorAll('.stat-num[data-target]');
  if (!nums.length) return;

  const obs = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el     = entry.target;
      const target = parseInt(el.dataset.target, 10);
      const sufijo = el.dataset.sufijo || '';
      let   inicio = 0;
      const duracion = 1400;
      const paso     = duracion / target;

      const tick = setInterval(() => {
        inicio += Math.ceil(target / (duracion / 16));
        if (inicio >= target) {
          el.textContent = target + sufijo;
          clearInterval(tick);
        } else {
          el.textContent = inicio + sufijo;
        }
      }, 16);

      obs.unobserve(el);
    });
  }, { threshold: 0.5 });

  nums.forEach(el => obs.observe(el));
})();
