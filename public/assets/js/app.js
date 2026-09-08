// public/assets/js/app.js
// Main application JavaScript — dark mode, mobile nav, scroll, cookie consent, copy, modals.

'use strict';

(function () {
  // ===== Dark Mode Toggle =====
  function initDarkMode() {
    const toggle = document.createElement('button');
    toggle.className = 'dark-mode-toggle';
    toggle.setAttribute('aria-label', 'Tukar mode gelap');
    toggle.setAttribute('type', 'button');
    toggle.innerHTML = '<span class="dark-mode-toggle__icon" aria-hidden="true">🌙</span> <span>Gelap</span>';

    // Dark mode toggle removed from header per request; kept in footer via CSS/JS if needed
    const saved = localStorage.getItem('uitm-dark-mode');
    if (saved === 'true') {
      document.documentElement.classList.add('dark-mode');
    }
  }

  // ===== Mobile Navigation =====
  function initMobileNav() {
    const toggle = document.querySelector('.mobile-nav-toggle');
    const nav = document.querySelector('.site-nav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
      const isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close on link click
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });

    // Close on escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  // ===== Scroll to Top =====
  function initScrollTop() {
    const btn = document.querySelector('.scroll-top');
    if (!btn) return;

    const toggleVisibility = function () {
      if (window.scrollY > 400) {
        btn.classList.add('is-visible');
      } else {
        btn.classList.remove('is-visible');
      }
    };

    window.addEventListener('scroll', toggleVisibility, { passive: true });
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // ===== Scroll Progress Bar =====
  function initScrollProgress() {
    const bar = document.createElement('div');
    bar.setAttribute('role', 'progressbar');
    bar.setAttribute('aria-label', 'Kemajuan skrol');
    bar.style.cssText = 'position:fixed;top:0;left:0;height:3px;background:var(--green);z-index:9999;transition:width .1s;width:0%;';
    document.body.appendChild(bar);

    window.addEventListener('scroll', function () {
      const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
      const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      bar.style.width = progress + '%';
    }, { passive: true });
  }

  // ===== Cookie Consent =====
  function initCookieConsent() {
    if (localStorage.getItem('uitm-cookie-consent') === 'accepted') return;

    const banner = document.createElement('div');
    banner.className = 'cookie-consent';
    banner.setAttribute('role', 'dialog');
    banner.setAttribute('aria-label', 'Notifikasi cookie');
    banner.setAttribute('aria-live', 'polite');
    banner.innerHTML =
      '<p>Kami menggunakan cookie untuk memastikan pengalaman terbaik anda. Klik Terima untuk setuju.</p>' +
      '<div class="cookie-consent__actions">' +
      '<button class="button button--ghost" data-cookie-action="decline">Tolak</button>' +
      '<button class="button button--primary" data-cookie-action="accept">Terima</button>' +
      '</div>';

    document.body.appendChild(banner);

    banner.querySelector('[data-cookie-action="accept"]').addEventListener('click', function () {
      localStorage.setItem('uitm-cookie-consent', 'accepted');
      banner.style.display = 'none';
    });

    banner.querySelector('[data-cookie-action="decline"]').addEventListener('click', function () {
      localStorage.setItem('uitm-cookie-consent', 'declined');
      banner.style.display = 'none';
    });
  }

  // ===== Copy to Clipboard =====
  function initCopyToClipboard() {
    // Handle data-copy-target buttons (from rate-schedule.php)
    document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const targetId = btn.getAttribute('data-copy-target');
        const target = document.getElementById(targetId);
        if (!target) return;
        const text = target.textContent.trim();
        copyToClipboard(text, btn);
      });
    });

    // Handle .account-number with appended copy button (from header/footer)
    const accountNumber = document.querySelector('.account-number');
    if (accountNumber && !accountNumber.nextElementSibling) {
      const copyBtn = document.createElement('button');
      copyBtn.className = 'button button--ghost';
      copyBtn.setAttribute('type', 'button');
      copyBtn.setAttribute('aria-label', 'Salin nombor akaun ke clipboard');
      copyBtn.textContent = 'Salin';
      copyBtn.style.marginLeft = '8px';
      copyBtn.style.fontSize = '.82rem';
      copyBtn.style.padding = '4px 10px';
      accountNumber.parentNode.appendChild(copyBtn);
      copyBtn.addEventListener('click', function () {
        copyToClipboard(accountNumber.textContent.trim(), copyBtn);
      });
    }
  }

  function copyToClipboard(text, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        showCopyFeedback(btn);
      });
    } else {
      const textarea = document.createElement('textarea');
      textarea.value = text;
      textarea.style.position = 'fixed';
      textarea.style.opacity = '0';
      document.body.appendChild(textarea);
      textarea.select();
      document.execCommand('copy');
      document.body.removeChild(textarea);
      showCopyFeedback(btn);
    }
  }

  function showCopyFeedback(btn) {
    const original = btn.textContent;
    btn.textContent = 'Disalin!';
    setTimeout(function () { btn.textContent = original; }, 2000);
  }

  // ===== Confirmation Modal =====
  function initConfirmationModals() {
    document.addEventListener('click', function (e) {
      const trigger = e.target.closest('[data-confirm]');
      if (!trigger) return;

      e.preventDefault();
      const message = trigger.getAttribute('data-confirm') || 'Anda pasti ingin melanjutkan?';
      showModal(message, trigger);
    });
  }

  function showModal(message, trigger) {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.innerHTML =
      '<div class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">' +
      '<h3 class="modal__title" id="modal-title">Pengesahan</h3>' +
      '<p class="modal__body">' + message + '</p>' +
      '<div class="modal__actions">' +
      '<button class="button" data-modal-action="cancel">Batal</button>' +
      '<button class="button button--primary" data-modal-action="confirm">Sahkan</button>' +
      '</div></div>';

    document.body.appendChild(overlay);

    // Focus trap
    const focusable = overlay.querySelectorAll('button');
    if (focusable.length) focusable[0].focus();

    overlay.classList.add('is-visible');

    overlay.querySelector('[data-modal-action="cancel"]').addEventListener('click', closeModal);
    overlay.querySelector('[data-modal-action="confirm"]').addEventListener('click', function () {
      closeModal();
      if (trigger.getAttribute('href')) {
        window.location.href = trigger.getAttribute('href');
      } else if (trigger.getAttribute('data-action')) {
        try { eval(trigger.getAttribute('data-action')); } catch (err) { /* ignore */ }
      }
    });

    // Close on overlay click
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeModal();
    });

    // Close on escape
    const escHandler = function (e) {
      if (e.key === 'Escape') { closeModal(); document.removeEventListener('keydown', escHandler); }
    };
    document.addEventListener('keydown', escHandler);

    function closeModal() {
      overlay.classList.remove('is-visible');
      setTimeout(function () { overlay.remove(); }, 250);
    }
  }

  // ===== Skeleton Loader =====
  function initSkeletonLoader() {
    const form = document.getElementById('rentalForm');
    if (!form) return;

    // Show skeleton briefly on page load
    const fieldsets = form.querySelectorAll('fieldset');
    fieldsets.forEach(function (fs) {
      fs.classList.add('is-loading');
    });

    setTimeout(function () {
      fieldsets.forEach(function (fs) {
        fs.classList.remove('is-loading');
      });
    }, 600);
  }

  // ===== Initialize All =====
  function init() {
    initDarkMode();
    initMobileNav();
    initScrollTop();
    initScrollProgress();
    initCookieConsent();
    initCopyToClipboard();
    initConfirmationModals();
    initSkeletonLoader();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
