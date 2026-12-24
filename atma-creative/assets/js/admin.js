/* ==========================================================================
   ATMA CREATIVE - CMS ADMIN PANEL UI SCRIPT
   Handles Mobile Sidebar, Modal Lifecycle, and Toast Notifications
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  const mobileToggle = document.getElementById('admin-mobile-toggle');
  const sidebar = document.querySelector('.admin-sidebar');

  if (mobileToggle && sidebar) {
    let backdrop = document.querySelector('.admin-sidebar-backdrop');
    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.className = 'admin-sidebar-backdrop';
      document.body.appendChild(backdrop);
    }

    const closeSidebar = () => {
      sidebar.classList.remove('open');
      backdrop.classList.remove('active');
    };

    mobileToggle.addEventListener('click', () => {
      const willOpen = !sidebar.classList.contains('open');
      sidebar.classList.toggle('open', willOpen);
      backdrop.classList.toggle('active', willOpen);
    });

    backdrop.addEventListener('click', closeSidebar);
  }

  // Toast helper exposed globally
  window.showAdminToast = function (message) {
    let toast = document.getElementById('admin-global-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'admin-global-toast';
      toast.className = 'admin-toast';
      toast.innerHTML = `
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span class="admin-toast-text"></span>
      `;
      document.body.appendChild(toast);
    }
    const textEl = toast.querySelector('.admin-toast-text');
    if (textEl) textEl.textContent = message;
    toast.classList.add('show');
    clearTimeout(toast._hideTimer);
    toast._hideTimer = setTimeout(() => {
      toast.classList.remove('show');
    }, 3200);
  };

  // Universal Modal close buttons & backdrop click
  document.querySelectorAll('.modal-close, .modal-close-trigger, .port-modal-close').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.modal-overlay').forEach((m) => m.classList.remove('active'));
    });
  });

  document.querySelectorAll('.modal-overlay').forEach((overlay) => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('active');
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay.active').forEach((m) => m.classList.remove('active'));
    }
  });
});
