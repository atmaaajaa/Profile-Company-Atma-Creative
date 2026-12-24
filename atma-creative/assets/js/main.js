/* ==========================================================================
   ATMA CREATIVE - MAIN PUBLIC INTERACTION SCRIPT
   Handles Navbar Toggle, Active States & Unified Background Canvas
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  // Mobile menu hamburger toggle
  const menuToggle = document.querySelector('.menu-toggle');
  const navLinks = document.querySelector('.nav-links');

  if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      const isExpanded = navLinks.classList.contains('open');
      menuToggle.setAttribute('aria-expanded', isExpanded);
    });

    document.addEventListener('click', (e) => {
      if (!menuToggle.contains(e.target) && !navLinks.contains(e.target) && navLinks.classList.contains('open')) {
        navLinks.classList.remove('open');
      }
    });
  }

  // Active navigation link indicator & smooth hash scroll (PHP routes)
  function normalizePagePath(pathname) {
    const clean = String(pathname || '/').split('?')[0].split('#')[0];
    if (clean === '/' || clean === '') return '/';
    return clean.replace(/\/index\.php$/i, '/').replace(/\/+$/, '') || '/';
  }

  const currentNormPath = normalizePagePath(window.location.pathname);
  const navItems = document.querySelectorAll('.nav-link');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  navItems.forEach((link) => {
    const href = link.getAttribute('href') || '';
    if (href.includes('#')) return;
    const linkNormPath = normalizePagePath(new URL(link.href, window.location.href).pathname);
    if (linkNormPath === currentNormPath) {
      link.classList.add('active');
    }
    link.addEventListener('click', () => {
      if (navLinks && navLinks.classList.contains('open')) {
        navLinks.classList.remove('open');
        if (menuToggle) menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // Smooth scroll for same-page #hash links (e.g. #visi-misi on tentang.php)
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const hashId = (anchor.getAttribute('href') || '').slice(1);
      const targetEl = hashId ? document.getElementById(hashId) : null;
      if (!targetEl) return;

      e.preventDefault();
      const header = document.querySelector('.site-header');
      const offset = header ? header.offsetHeight + 8 : 84;
      const currentScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
      const targetTop = Math.max(0, Math.round(targetEl.getBoundingClientRect().top + currentScrollY - offset));
      window.scrollTo({
        top: targetTop,
        behavior: prefersReducedMotion ? 'auto' : 'smooth'
      });
    });
  });

  // Inject current year in footer copyright
  const yearElement = document.getElementById('current-year');
  if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
  }

  // ----------------------------------------------------------------------
  // UNIFIED FULL-VIEWPORT FIXED CANVAS BACKGROUND (ALL PUBLIC PAGES/SECTIONS)
  // ----------------------------------------------------------------------
  if (!document.querySelector('.admin-layout')) {
    if (!document.querySelector('.atma-global-canvas')) {
      const globalCanvas = document.createElement('div');
      globalCanvas.className = 'atma-global-canvas';
      globalCanvas.setAttribute('aria-hidden', 'true');
      globalCanvas.innerHTML = `
        <svg class="atma-bg-layer atma-bg-tl" viewBox="0 0 310 215" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <radialGradient id="atmaGlobalTL1" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(10 10) rotate(36) scale(205)">
              <stop offset="0%" stop-color="#FF7A3D" stop-opacity="0.58"/>
              <stop offset="65%" stop-color="#FDBA8C" stop-opacity="0.34"/>
              <stop offset="100%" stop-color="#FDBA8C" stop-opacity="0.1"/>
            </radialGradient>
          </defs>
          <path d="M0 0H188C164 88 96 150 0 172V0Z" fill="#FAD7C0" fill-opacity="0.55"/>
          <path d="M0 0H142C122 68 72 118 0 136V0Z" fill="url(#atmaGlobalTL1)"/>
          <path d="M210 0C184 98 110 172 0 198" stroke="#E8A27B" stroke-width="1.2" stroke-opacity="0.68"/>
          <circle cx="192" cy="8" r="46" stroke="#FAD9C2" stroke-width="16" stroke-opacity="0.6"/>
          <circle cx="192" cy="8" r="64" stroke="#E8A27B" stroke-width="1.1" stroke-opacity="0.45"/>
        </svg>

        <svg class="atma-bg-layer atma-bg-br" viewBox="0 0 300 225" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="atmaGlobalBR1" x1="160" y1="80" x2="300" y2="225" gradientUnits="userSpaceOnUse">
              <stop offset="0%" stop-color="#FDBA8C" stop-opacity="0.52"/>
              <stop offset="100%" stop-color="#FF7A3D" stop-opacity="0.34"/>
            </linearGradient>
          </defs>
          <circle cx="255" cy="185" r="142" stroke="#E8A27B" stroke-width="1.2" stroke-opacity="0.42"/>
          <circle cx="255" cy="185" r="110" stroke="#FAD8C2" stroke-width="26" stroke-opacity="0.58"/>
          <path d="M300 225V62C212 72 152 132 142 225H300Z" fill="url(#atmaGlobalBR1)"/>
          <path d="M118 225C134 128 202 68 300 48" stroke="#E8A27B" stroke-width="1.1" stroke-opacity="0.48"/>
        </svg>

        <div class="atma-bg-layer atma-bg-bottom">
          <svg viewBox="0 0 1440 112" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%; display: block;">
            <path d="M-20 96C150 54 315 62 495 114" stroke="#E8A480" stroke-width="1.3" stroke-opacity="0.72"/>
            <path d="M935 114C1098 68 1272 54 1460 66" stroke="#E8A480" stroke-width="1.2" stroke-opacity="0.62"/>
          </svg>
          <span class="atma-bg-dot"></span>
        </div>
      `;
      document.body.insertBefore(globalCanvas, document.body.firstChild);
    }

    document.querySelectorAll('section').forEach((section) => {
      if (section.parentElement && section.parentElement.closest('section')) return;
      section.classList.add('atma-transparent-section');
    });
  }
});
