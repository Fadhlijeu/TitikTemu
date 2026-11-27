/**
 * TitikTemu — Interactive JS & Motion Engine
 * Reduced-motion aware, zero blocking native dialogs, zero inline style mutations.
 */
(() => {
  'use strict';

  const prefersReduced = () =>
    Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

  const isDesktopViewport = () =>
    Boolean(window.matchMedia && window.matchMedia('(min-width: 992px)').matches);

  const FOCUSABLE_SELECTOR =
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

  /* --------------------------------------------------------------------------
     1. Off-Canvas Drawers ([data-drawer-open], [data-drawer-close], [data-drawer])
     -------------------------------------------------------------------------- */
  function initDrawers() {
    const drawers = Array.from(document.querySelectorAll('[data-drawer]'));
    if (drawers.length === 0) return;

    let activeDrawerId = null;
    const lastTriggerMap = new Map();
    const closeTimers = new Map();
    const inertAppliedElements = new Set();

    function getBackdrop(drawerId) {
      return document.querySelector(`.tt-drawer-backdrop[data-drawer-close="${CSS.escape(drawerId)}"]`);
    }

    function setOpenersExpanded(drawerId, expanded) {
      document.querySelectorAll(`[data-drawer-open="${CSS.escape(drawerId)}"]`).forEach((btn) => {
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      });
    }

    function restoreBackgroundInert() {
      inertAppliedElements.forEach((el) => {
        el.inert = false;
      });
      inertAppliedElements.clear();
    }

    function applyBackgroundInert(drawer, backdrop) {
      restoreBackgroundInert();
      let current = drawer;
      while (current && current !== document.body && current.parentElement) {
        const siblings = Array.from(current.parentElement.children);
        siblings.forEach((sibling) => {
          if (
            sibling === current ||
            sibling === backdrop ||
            sibling.tagName === 'SCRIPT' ||
            sibling.tagName === 'STYLE' ||
            sibling.tagName === 'DIALOG'
          ) {
            return;
          }
          if (!sibling.inert) {
            sibling.inert = true;
            inertAppliedElements.add(sibling);
          }
        });
        current = current.parentElement;
      }
    }

    function getDrawerFocusables(drawer) {
      return Array.from(drawer.querySelectorAll(FOCUSABLE_SELECTOR)).filter(
        (el) => !el.closest('[hidden]') && el.getClientRects().length > 0
      );
    }

    function clearPendingCloseTimer(drawerId) {
      const pendingTimer = closeTimers.get(drawerId);
      if (pendingTimer) {
        clearTimeout(pendingTimer);
        closeTimers.delete(drawerId);
      }
    }

    function syncResponsiveDrawers() {
      const publicNav = document.querySelector('[data-drawer="public-nav-drawer"]');
      const adminSidebar = document.querySelector('[data-drawer="admin-sidebar-drawer"]');

      if (isDesktopViewport()) {
        restoreBackgroundInert();

        if (publicNav) {
          clearPendingCloseTimer('public-nav-drawer');
          publicNav.classList.remove('is-open');
          publicNav.setAttribute('aria-hidden', 'true');
          publicNav.hidden = true;
          publicNav.inert = false;
          const publicBackdrop = getBackdrop('public-nav-drawer');
          if (publicBackdrop) {
            publicBackdrop.classList.remove('is-open');
            publicBackdrop.hidden = true;
          }
          setOpenersExpanded('public-nav-drawer', false);
          if (activeDrawerId === 'public-nav-drawer') {
            activeDrawerId = null;
          }
        }

        if (adminSidebar) {
          clearPendingCloseTimer('admin-sidebar-drawer');
          adminSidebar.classList.remove('is-open');
          adminSidebar.removeAttribute('aria-hidden');
          adminSidebar.inert = false;
          const adminBackdrop = getBackdrop('admin-sidebar-drawer');
          if (adminBackdrop) {
            adminBackdrop.classList.remove('is-open');
            adminBackdrop.hidden = true;
          }
          setOpenersExpanded('admin-sidebar-drawer', false);
          if (activeDrawerId === 'admin-sidebar-drawer') {
            activeDrawerId = null;
          }
        }

        document.body.classList.remove('tt-scroll-lock');
      } else if (adminSidebar && !adminSidebar.classList.contains('is-open')) {
        adminSidebar.setAttribute('aria-hidden', 'true');
        adminSidebar.inert = true;
      }
    }

    function openDrawer(drawerId, triggerEl) {
      if (isDesktopViewport() && (drawerId === 'public-nav-drawer' || drawerId === 'admin-sidebar-drawer')) {
        return;
      }

      const drawer = document.querySelector(`[data-drawer="${CSS.escape(drawerId)}"]`);
      if (!drawer) return;

      if (activeDrawerId && activeDrawerId !== drawerId) {
        closeDrawer(activeDrawerId, { restoreFocus: false, immediate: true });
      }

      clearPendingCloseTimer(drawerId);

      if (triggerEl) {
        lastTriggerMap.set(drawerId, triggerEl);
      }

      const backdrop = getBackdrop(drawerId);
      if (drawer.hasAttribute('hidden')) {
        drawer.hidden = false;
      }
      if (backdrop) {
        backdrop.hidden = false;
      }

      drawer.inert = false;
      drawer.setAttribute('aria-hidden', 'false');
      applyBackgroundInert(drawer, backdrop);

      void drawer.offsetHeight;

      drawer.classList.add('is-open');
      if (backdrop) {
        backdrop.classList.add('is-open');
      }
      document.body.classList.add('tt-scroll-lock');
      setOpenersExpanded(drawerId, true);
      activeDrawerId = drawerId;

      const focusTarget =
        drawer.querySelector(`[data-drawer-close="${CSS.escape(drawerId)}"]`) ||
        drawer.querySelector(FOCUSABLE_SELECTOR);
      if (focusTarget && typeof focusTarget.focus === 'function') {
        focusTarget.focus();
      }
    }

    function closeDrawer(drawerId, options = { restoreFocus: true, immediate: false }) {
      const drawer = document.querySelector(`[data-drawer="${CSS.escape(drawerId)}"]`);
      if (!drawer) return;

      clearPendingCloseTimer(drawerId);

      const backdrop = getBackdrop(drawerId);
      drawer.classList.remove('is-open');
      if (backdrop) {
        backdrop.classList.remove('is-open');
      }
      document.body.classList.remove('tt-scroll-lock');
      setOpenersExpanded(drawerId, false);
      restoreBackgroundInert();

      if (activeDrawerId === drawerId) {
        activeDrawerId = null;
      }

      const finalizeClose = () => {
        if (drawer.classList.contains('is-open')) return;
        if (backdrop) {
          backdrop.hidden = true;
        }
        if (drawerId === 'admin-sidebar-drawer') {
          if (!isDesktopViewport()) {
            drawer.setAttribute('aria-hidden', 'true');
            drawer.inert = true;
          } else {
            drawer.removeAttribute('aria-hidden');
            drawer.inert = false;
          }
        } else {
          drawer.setAttribute('aria-hidden', 'true');
          drawer.hidden = true;
        }
      };

      if (options.immediate || prefersReduced()) {
        finalizeClose();
      } else {
        const timer = setTimeout(finalizeClose, 300);
        closeTimers.set(drawerId, timer);
        drawer.addEventListener(
          'transitionend',
          (e) => {
            if (e.target === drawer) {
              clearTimeout(timer);
              closeTimers.delete(drawerId);
              finalizeClose();
            }
          },
          { once: true }
        );
      }

      if (options.restoreFocus) {
        const trigger = lastTriggerMap.get(drawerId);
        if (trigger && typeof trigger.focus === 'function') {
          trigger.focus();
        }
      }
    }

    document.addEventListener('click', (e) => {
      const openTrigger = e.target.closest('[data-drawer-open]');
      if (openTrigger) {
        const id = openTrigger.getAttribute('data-drawer-open');
        if (id) openDrawer(id, openTrigger);
        return;
      }

      const closeTrigger = e.target.closest('[data-drawer-close]');
      if (closeTrigger) {
        const id = closeTrigger.getAttribute('data-drawer-close');
        if (id) closeDrawer(id, { restoreFocus: true });
        return;
      }

      const drawerLink = e.target.closest('[data-drawer] .tt-drawer-link[href]');
      if (drawerLink) {
        const parentDrawer = drawerLink.closest('[data-drawer]');
        if (parentDrawer) {
          closeDrawer(parentDrawer.getAttribute('data-drawer'), { restoreFocus: false });
        }
      }
    });

    document.addEventListener('keydown', (e) => {
      if (!activeDrawerId) return;

      if (e.key === 'Escape') {
        closeDrawer(activeDrawerId, { restoreFocus: true });
        return;
      }

      if (e.key === 'Tab') {
        const drawer = document.querySelector(`[data-drawer="${CSS.escape(activeDrawerId)}"]`);
        if (!drawer || !drawer.classList.contains('is-open')) return;

        const focusables = getDrawerFocusables(drawer);
        if (focusables.length === 0) {
          e.preventDefault();
          return;
        }

        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        const activeEl = document.activeElement;

        if (!drawer.contains(activeEl)) {
          e.preventDefault();
          (e.shiftKey ? last : first).focus();
          return;
        }

        if (e.shiftKey && activeEl === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && activeEl === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });

    if (window.matchMedia) {
      const mq = window.matchMedia('(min-width: 992px)');
      mq.addEventListener('change', syncResponsiveDrawers);
    }
    syncResponsiveDrawers();
  }

  /* --------------------------------------------------------------------------
     2. Accessible Confirmation <dialog> ([data-confirm])
     -------------------------------------------------------------------------- */
  function initConfirmDialogs() {
    let dialogEl = null;
    let activeConfirmHandler = null;
    let activeTrigger = null;
    const confirmedBypass = new WeakSet();

    function ensureDialog() {
      if (dialogEl) return dialogEl;

      dialogEl = document.createElement('dialog');
      dialogEl.id = 'tt-confirm-dialog';
      dialogEl.className = 'tt-dialog';
      dialogEl.setAttribute('aria-labelledby', 'tt-confirm-title');
      dialogEl.setAttribute('aria-describedby', 'tt-confirm-message');

      const header = document.createElement('div');
      header.className = 'tt-dialog-header';
      const title = document.createElement('h2');
      title.id = 'tt-confirm-title';
      title.className = 'tt-dialog-title';
      header.appendChild(title);

      const body = document.createElement('div');
      body.className = 'tt-dialog-body';
      const message = document.createElement('p');
      message.id = 'tt-confirm-message';
      message.className = 'mb-0';
      body.appendChild(message);

      const actions = document.createElement('div');
      actions.className = 'tt-dialog-actions';

      const cancelBtn = document.createElement('button');
      cancelBtn.type = 'button';
      cancelBtn.className = 'btn-tt btn-tt-secondary btn-tt-sm';
      cancelBtn.setAttribute('data-dialog-cancel', '');

      const okBtn = document.createElement('button');
      okBtn.type = 'button';
      okBtn.className = 'btn-tt btn-tt-primary btn-tt-sm';
      okBtn.setAttribute('data-dialog-ok', '');

      actions.appendChild(cancelBtn);
      actions.appendChild(okBtn);

      dialogEl.appendChild(header);
      dialogEl.appendChild(body);
      dialogEl.appendChild(actions);
      document.body.appendChild(dialogEl);

      cancelBtn.addEventListener('click', () => {
        dialogEl.close('cancel');
      });

      okBtn.addEventListener('click', () => {
        const handler = activeConfirmHandler;
        activeConfirmHandler = null;
        dialogEl.close('confirm');
        if (typeof handler === 'function') {
          handler();
        }
      });

      dialogEl.addEventListener('click', (e) => {
        if (e.target === dialogEl) {
          dialogEl.close('cancel');
        }
      });

      dialogEl.addEventListener('close', () => {
        activeConfirmHandler = null;
        if (dialogEl.returnValue !== 'confirm' && activeTrigger && typeof activeTrigger.focus === 'function') {
          activeTrigger.focus();
        }
        activeTrigger = null;
      });

      return dialogEl;
    }

    function openConfirm(targetEl, triggerEl, onConfirm) {
      const dialog = ensureDialog();
      const titleEl = dialog.querySelector('#tt-confirm-title');
      const msgEl = dialog.querySelector('#tt-confirm-message');
      const okBtn = dialog.querySelector('[data-dialog-ok]');
      const cancelBtn = dialog.querySelector('[data-dialog-cancel]');

      const message = targetEl.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
      const title = targetEl.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
      const okLabel = targetEl.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';
      const cancelLabel = targetEl.getAttribute('data-confirm-cancel') || 'Batal';
      const variant = targetEl.getAttribute('data-confirm-variant') || 'primary';

      titleEl.textContent = title;
      msgEl.textContent = message;
      okBtn.textContent = okLabel;
      cancelBtn.textContent = cancelLabel;
      okBtn.className =
        variant === 'danger' ? 'btn-tt btn-tt-danger btn-tt-sm' : 'btn-tt btn-tt-primary btn-tt-sm';

      activeConfirmHandler = onConfirm;
      activeTrigger = triggerEl || targetEl;

      if (typeof dialog.showModal === 'function') {
        dialog.showModal();
        cancelBtn.focus();
      }
    }

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
      if (confirmedBypass.has(form)) {
        confirmedBypass.delete(form);
        return;
      }

      e.preventDefault();
      openConfirm(form, e.submitter || form.querySelector('button[type="submit"]'), () => {
        confirmedBypass.add(form);
        HTMLFormElement.prototype.submit.call(form);
      });
    });

    document.addEventListener('click', (e) => {
      const control = e.target.closest('button[data-confirm], a[data-confirm]');
      if (!control) return;
      if (confirmedBypass.has(control)) {
        confirmedBypass.delete(control);
        return;
      }

      e.preventDefault();
      openConfirm(control, control, () => {
        if (control.tagName === 'A' && control.getAttribute('href')) {
          window.location.assign(control.getAttribute('href'));
          return;
        }
        confirmedBypass.add(control);
        control.click();
      });
    });
  }

  /* --------------------------------------------------------------------------
     3. Discovery Filter Tabs ([data-filter-tab] / [data-filter-item])
     -------------------------------------------------------------------------- */
  function initDiscoveryTabs() {
    const tabs = Array.from(document.querySelectorAll('[data-filter-tab]'));
    const items = Array.from(document.querySelectorAll('[data-filter-item]'));
    if (tabs.length === 0 || items.length === 0) return;

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const filter = tab.getAttribute('data-filter-tab') || 'all';

        tabs.forEach((t) => {
          const isCurrent = t === tab;
          t.classList.toggle('active', isCurrent);
          t.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
        });

        items.forEach((item) => {
          const type = item.getAttribute('data-type') || '';
          const matches = filter === 'all' || type === filter;

          item.classList.remove('is-filtering-in', 'is-entering');
          if (matches) {
            item.classList.remove('is-hidden');
            void item.offsetWidth;
            item.classList.add('is-filtering-in');
          } else {
            item.classList.add('is-hidden');
          }
        });
      });
    });
  }

  /* --------------------------------------------------------------------------
     4. Item Gallery Switcher ([data-gallery-thumb] / [data-gallery-main])
     -------------------------------------------------------------------------- */
  function initGallerySwitcher() {
    const mainImg = document.querySelector('[data-gallery-main]');
    const thumbs = Array.from(document.querySelectorAll('[data-gallery-thumb]'));
    if (!mainImg || thumbs.length === 0) return;

    let swapTimer = null;

    thumbs.forEach((thumb) => {
      thumb.addEventListener('click', () => {
        const nextSrc = thumb.getAttribute('data-gallery-src') || thumb.getAttribute('src');
        if (!nextSrc || mainImg.getAttribute('src') === nextSrc) {
          thumbs.forEach((t) => {
            t.classList.toggle('is-active', t === thumb);
            t.setAttribute('aria-current', t === thumb ? 'true' : 'false');
          });
          return;
        }

        thumbs.forEach((t) => {
          const isCurrent = t === thumb;
          t.classList.toggle('is-active', isCurrent);
          t.setAttribute('aria-current', isCurrent ? 'true' : 'false');
        });

        if (prefersReduced()) {
          mainImg.src = nextSrc;
          return;
        }

        if (swapTimer) clearTimeout(swapTimer);
        mainImg.classList.add('is-swapping');
        swapTimer = setTimeout(() => {
          mainImg.src = nextSrc;
          mainImg.classList.remove('is-swapping');
        }, 90);
      });
    });
  }

  /* --------------------------------------------------------------------------
     5. Non-Blocking Upload Previews ([data-upload-input], #image-input)
     -------------------------------------------------------------------------- */
  function initUploadPreviews() {
    const inputs = new Set([
      ...document.querySelectorAll('input[type="file"][data-upload-input]'),
      ...document.querySelectorAll('#image-input'),
    ]);

    inputs.forEach((input) => {
      const previewSelector = input.getAttribute('data-upload-preview');
      const previewEl =
        (previewSelector ? document.querySelector(previewSelector) : null) ||
        input.parentElement?.querySelector('[data-upload-preview]') ||
        document.querySelector('#image-preview');

      if (!previewEl) return;

      const errorSelector = input.getAttribute('data-upload-error');
      let errorEl =
        (errorSelector ? document.querySelector(errorSelector) : null) ||
        input.parentElement?.querySelector('[data-upload-error]');

      if (!errorEl) {
        errorEl = document.createElement('div');
        errorEl.className = 'tt-upload-error';
        errorEl.setAttribute('role', 'alert');
        errorEl.hidden = true;
        previewEl.insertAdjacentElement('afterend', errorEl);
      }

      const maxFiles = Number(input.getAttribute('data-max-files') || 4);
      const maxSizeMb = Number(input.getAttribute('data-max-size-mb') || 5);
      const maxBytes = maxSizeMb * 1024 * 1024;

      const rawAccept = input.getAttribute('data-accept') || input.getAttribute('accept') || 'image/jpeg,image/png,image/webp';
      const allowedTypes = rawAccept
        .split(',')
        .map((s) => s.trim().toLowerCase())
        .filter((s) => s && s !== 'image/svg+xml' && s !== '.svg');

      function showError(msg) {
        errorEl.textContent = msg;
        errorEl.hidden = false;
        input.classList.add('is-invalid');
      }

      function clearError() {
        errorEl.textContent = '';
        errorEl.hidden = true;
        input.classList.remove('is-invalid');
      }

      input.addEventListener('change', (e) => {
        previewEl.innerHTML = '';
        clearError();

        const files = Array.from(e.target.files || []);
        if (files.length === 0) return;

        if (files.length > maxFiles) {
          showError(`Maksimal ${maxFiles} berkas yang dapat diunggah sekaligus.`);
          e.target.value = '';
          return;
        }

        const rejected = [];
        const validFiles = [];

        files.forEach((file) => {
          const mime = (file.type || '').toLowerCase();
          const nameLower = (file.name || '').toLowerCase();

          if (mime === 'image/svg+xml' || nameLower.endsWith('.svg')) {
            rejected.push(`${file.name}: format SVG tidak diizinkan demi keamanan.`);
            return;
          }

          const typeAllowed =
            allowedTypes.length === 0 ||
            allowedTypes.some((allowed) => {
              if (allowed === 'image/*') return mime.startsWith('image/');
              if (allowed.startsWith('.')) return nameLower.endsWith(allowed);
              return mime === allowed;
            });

          if (!typeAllowed) {
            rejected.push(`${file.name}: format berkas tidak didukung.`);
            return;
          }

          if (file.size > maxBytes) {
            rejected.push(`${file.name}: ukuran melebihi batas ${maxSizeMb} MB.`);
            return;
          }

          validFiles.push(file);
        });

        if (rejected.length > 0) {
          showError(rejected[0]);
          e.target.value = '';
          return;
        }

        validFiles.forEach((file) => {
          const item = document.createElement('div');
          item.className = 'tt-upload-thumb';

          if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (evt) => {
              const img = document.createElement('img');
              img.className = 'tt-upload-thumb-img';
              img.alt = file.name;
              img.src = String(evt.target?.result || '');
              item.appendChild(img);
              previewEl.appendChild(item);
            };
            reader.readAsDataURL(file);
          } else {
            const chip = document.createElement('span');
            chip.className = 'tt-upload-file-chip';
            chip.textContent = file.name;
            item.appendChild(chip);
            previewEl.appendChild(item);
          }
        });
      });
    });
  }

  /* --------------------------------------------------------------------------
     6. Live Character Counters ([data-char-counter])
     -------------------------------------------------------------------------- */
  function initCharCounters() {
    const fields = document.querySelectorAll('[data-char-counter]');
    fields.forEach((field) => {
      const targetSelector = field.getAttribute('data-char-target');
      let counterEl =
        (targetSelector ? document.querySelector(targetSelector) : null) ||
        field.parentElement?.querySelector('.tt-char-counter, .form-char-counter');

      if (!counterEl) {
        counterEl = document.createElement('div');
        counterEl.className = 'tt-char-counter';
        field.insertAdjacentElement('afterend', counterEl);
      }

      const minLen = Number(field.getAttribute('data-min-length') || 0);
      const maxLen = Number(field.getAttribute('maxlength') || field.getAttribute('data-max-length') || 0);

      function updateCounter() {
        const len = (field.value || '').length;
        counterEl.classList.remove('is-warning', 'is-valid', 'is-over');

        if (maxLen > 0) {
          counterEl.textContent = minLen > 0 ? `${len} / ${maxLen} karakter (min ${minLen})` : `${len} / ${maxLen} karakter`;
          if (len > maxLen) {
            counterEl.classList.add('is-over');
          } else if (len >= maxLen * 0.9) {
            counterEl.classList.add('is-warning');
          } else if (minLen > 0 && len >= minLen) {
            counterEl.classList.add('is-valid');
          }
        } else if (minLen > 0) {
          counterEl.textContent = `${len} karakter (min ${minLen})`;
          if (len >= minLen) {
            counterEl.classList.add('is-valid');
          } else if (len > 0) {
            counterEl.classList.add('is-warning');
          }
        } else {
          counterEl.textContent = `${len} karakter`;
        }
      }

      field.addEventListener('input', updateCounter);
      updateCounter();
    });
  }

  /* --------------------------------------------------------------------------
     7. Dismissible Alerts ([data-dismiss-alert], .alert.alert-dismissible)
     -------------------------------------------------------------------------- */
  function initAlerts() {
    function dismissAlert(alertEl) {
      if (!alertEl || alertEl.classList.contains('is-dismissing')) return;
      if (prefersReduced()) {
        alertEl.remove();
        return;
      }
      alertEl.classList.add('is-dismissing');
      const cleanup = () => {
        if (alertEl.parentNode) alertEl.remove();
      };
      const timer = setTimeout(cleanup, 220);
      alertEl.addEventListener(
        'transitionend',
        (e) => {
          if (e.target === alertEl) {
            clearTimeout(timer);
            cleanup();
          }
        },
        { once: true }
      );
    }

    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-dismiss-alert]');
      if (!btn) return;
      const alertEl = btn.closest('.tt-alert, .alert');
      dismissAlert(alertEl);
    });

    const autoAlerts = document.querySelectorAll('.tt-alert.alert-dismissible, .alert.alert-dismissible');
    autoAlerts.forEach((alertEl) => {
      let timerId = null;

      function startTimer() {
        if (timerId) clearTimeout(timerId);
        timerId = setTimeout(() => dismissAlert(alertEl), 6000);
      }

      function pauseTimer() {
        if (timerId) {
          clearTimeout(timerId);
          timerId = null;
        }
      }

      alertEl.addEventListener('mouseenter', pauseTimer);
      alertEl.addEventListener('focusin', pauseTimer);
      alertEl.addEventListener('mouseleave', startTimer);
      alertEl.addEventListener('focusout', startTimer);
      startTimer();
    });
  }

  /* --------------------------------------------------------------------------
     8. Form Submit Loading States (Respects e.defaultPrevented)
     -------------------------------------------------------------------------- */
  function initSubmitStates() {
    const disableTimers = new Set();

    function resetSubmitLoadingStates() {
      disableTimers.forEach((timerId) => clearTimeout(timerId));
      disableTimers.clear();
      document.querySelectorAll('.is-loading').forEach((btn) => {
        btn.classList.remove('is-loading');
        btn.removeAttribute('aria-busy');
        if ('disabled' in btn) {
          btn.disabled = false;
        }
      });
    }

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!(form instanceof HTMLFormElement) || e.defaultPrevented) return;

      const submitBtn = e.submitter || form.querySelector('button[type="submit"]');
      if (!submitBtn || submitBtn.disabled) return;

      submitBtn.classList.add('is-loading');
      submitBtn.setAttribute('aria-busy', 'true');
      const timerId = setTimeout(() => {
        disableTimers.delete(timerId);
        if (submitBtn.classList.contains('is-loading')) {
          submitBtn.disabled = true;
        }
      }, 50);
      disableTimers.add(timerId);
    });

    window.addEventListener('pageshow', (e) => {
      if (e.persisted || document.querySelector('.is-loading')) {
        resetSubmitLoadingStates();
      }
    });
  }

  /* --------------------------------------------------------------------------
     9. Navbar Scroll Elevation (.app-navbar.is-scrolled)
     -------------------------------------------------------------------------- */
  function initNavbarScroll() {
    const navbar = document.querySelector('.app-navbar');
    if (!navbar) return;

    const updateScrollState = () => {
      navbar.classList.toggle('is-scrolled', window.scrollY > 10);
    };

    window.addEventListener('scroll', updateScrollState, { passive: true });
    updateScrollState();
  }

  document.addEventListener('DOMContentLoaded', () => {
    initDrawers();
    initConfirmDialogs();
    initDiscoveryTabs();
    initGallerySwitcher();
    initUploadPreviews();
    initCharCounters();
    initAlerts();
    initSubmitStates();
    initNavbarScroll();
  });
})();
