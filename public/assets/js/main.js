/**
 * TitikTemu — Accessible Interactive & Motion Engine
 * Supports prefers-reduced-motion, responsive drawers (inert + focus restore),
 * native <dialog> confirmations, mosaic filtering, gallery, upload previews & parallax.
 */
(() => {
  'use strict';

  const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const isDesktopLg = () => window.innerWidth >= 992;

  /* ------------------------------------------------------------------------
   * 0. Landing Hero Asset Curtain Preloader (Holds Curtain + Animations until Ready)
   *
   * Strategy: Show opaque sky-tone curtain immediately (via html.tt-hero-pending CSS).
   * Wait for all visible hero images to fully load+decode, then fade curtain out.
   * Safety timeout: 3800ms so users never wait more than ~4s even on slow connections.
   * On slow networks (Railway cold-start), preload <link> tags help the browser fetch
   * WebP images in parallel with the HTML parse, reducing effective wait time.
   * --------------------------------------------------------------------- */
  function initHeroStagePreloader() {
    const root = document.documentElement;
    const curtain = document.getElementById('tt-hero-curtain');
    if (!curtain) {
      root.classList.remove('tt-hero-pending');
      return;
    }

    // Skip curtain if user prefers reduced motion
    if (prefersReducedMotion()) {
      root.classList.remove('tt-hero-pending');
      curtain.hidden = true;
      return;
    }

    let revealed = false;
    const finishReveal = () => {
      if (revealed) return;
      revealed = true;
      // Double-rAF ensures the browser paints one frame with the full class removed
      // before the CSS transition starts — prevents a flash of blank then jump
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          root.classList.remove('tt-hero-pending');
          let done = false;
          const cleanupCurtain = () => {
            if (done) return;
            done = true;
            curtain.hidden = true;
          };
          curtain.addEventListener('transitionend', cleanupCurtain, { once: true });
          // Fallback: hide if transitionend never fires (e.g., display:none browser quirk)
          setTimeout(cleanupCurtain, 500);
        });
      });
    };

    // Collect ALL eager-loaded hero images regardless of visibility
    // (responsive CSS may hide some images on mobile or desktop, but browser still fetches them;
    //  filtering by visibility caused curtain to skip on desktop when all collage imgs were hidden
    //  at that breakpoint — resulting in immediate resolve with zero images tracked)
    const stageImgs = Array.from(
      document.querySelectorAll('.collage-stage img, .handover-seam img')
    ).filter((img) => img.loading !== 'lazy');

    const imgPromises = stageImgs.map((img) => {
      // If already complete (cached), skip straight to decode
      const waitLoad = img.complete
        ? Promise.resolve()
        : new Promise((resolve) => {
            img.addEventListener('load', resolve, { once: true });
            img.addEventListener('error', resolve, { once: true }); // broken img still reveals
          });

      return waitLoad.then(() => {
        if (typeof img.decode === 'function') {
          return img.decode().catch(() => {}); // decode failure is non-fatal
        }
        return Promise.resolve();
      });
    });

    const fontsReady = document.fonts && document.fonts.ready
      ? document.fonts.ready.catch(() => {})
      : Promise.resolve();

    // 4500ms safety cap: fast loads reveal immediately once WebP decode completes;
    // slow Railway cold-starts stay behind the sky curtain until ready
    const safetyTimeout = new Promise((resolve) => setTimeout(resolve, 4500));

    Promise.race([
      Promise.all([...imgPromises, fontsReady]),
      safetyTimeout,
    ]).then(finishReveal);

    // bfcache restore: page already rendered, curtain should vanish immediately
    window.addEventListener('pageshow', (e) => {
      if (e.persisted) {
        root.classList.remove('tt-hero-pending');
        curtain.hidden = true;
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 1. Responsive Drawers (Public Nav Drawer & Admin Sidebar Drawer)
   * --------------------------------------------------------------------- */
  function initDrawers() {
    const backdrop = document.getElementById('tt-drawer-backdrop');
    let activeDrawer = null;
    let lastTrigger = null;

    const closeDrawer = (restoreFocus = true) => {
      if (!activeDrawer) return;
      activeDrawer.classList.remove('is-open');
      if (activeDrawer.id === 'public-nav-drawer' || !isDesktopLg()) {
        activeDrawer.setAttribute('aria-hidden', 'true');
        activeDrawer.inert = true;
      }
      if (backdrop) {
        backdrop.classList.remove('is-open');
      }
      document.body.style.overflow = '';
      if (restoreFocus && lastTrigger && typeof lastTrigger.focus === 'function') {
        lastTrigger.focus();
      }
      activeDrawer = null;
      lastTrigger = null;
    };

    const syncResponsiveDrawers = () => {
      const publicDrawer = document.getElementById('public-nav-drawer');
      const adminSidebar = document.querySelector('[data-drawer="admin-sidebar-drawer"]');
      if (isDesktopLg()) {
        if (activeDrawer) {
          closeDrawer(false);
        }
        if (publicDrawer) {
          publicDrawer.setAttribute('aria-hidden', 'true');
          publicDrawer.inert = true;
        }
        if (adminSidebar) {
          adminSidebar.removeAttribute('aria-hidden');
          adminSidebar.inert = false;
        }
      } else {
        if (publicDrawer && !publicDrawer.classList.contains('is-open')) {
          publicDrawer.setAttribute('aria-hidden', 'true');
          publicDrawer.inert = true;
        }
        if (adminSidebar && !adminSidebar.classList.contains('is-open')) {
          adminSidebar.setAttribute('aria-hidden', 'true');
          adminSidebar.inert = true;
        }
      }
    };

    document.addEventListener('click', (e) => {
      const openBtn = e.target.closest('[data-drawer-open]');
      if (openBtn) {
        const targetName = openBtn.getAttribute('data-drawer-open');
        const drawer = document.querySelector(`[data-drawer="${targetName}"]`) || document.getElementById(targetName);
        if (!drawer) return;
        lastTrigger = openBtn;
        activeDrawer = drawer;
        drawer.removeAttribute('aria-hidden');
        drawer.inert = false;
        drawer.classList.add('is-open');
        if (backdrop) {
          backdrop.classList.add('is-open');
        }
        document.body.style.overflow = 'hidden';
        const focusEl = drawer.querySelector('button, a, input');
        if (focusEl) focusEl.focus();
        return;
      }

      if (e.target.closest('[data-drawer-close]') || (backdrop && e.target === backdrop)) {
        closeDrawer(true);
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && activeDrawer) {
        closeDrawer(true);
      }
    });

    let resizeTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(syncResponsiveDrawers, 120);
    });

    syncResponsiveDrawers();
  }

  /* ------------------------------------------------------------------------
   * 2. Navbar User Dropdown Toggle
   * --------------------------------------------------------------------- */
  function initDropdowns() {
    document.addEventListener('click', (e) => {
      const toggle = e.target.closest('.dropdown-toggle');
      const allMenus = document.querySelectorAll('.dropdown-menu.show');

      if (toggle) {
        e.preventDefault();
        const wrap = toggle.closest('.dropdown');
        const menu = wrap ? wrap.querySelector('.dropdown-menu') : null;
        if (!menu) return;
        const willOpen = !menu.classList.contains('show');
        allMenus.forEach((m) => {
          m.classList.remove('show');
          const t = m.closest('.dropdown')?.querySelector('.dropdown-toggle');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
        if (willOpen) {
          menu.classList.add('show');
          toggle.setAttribute('aria-expanded', 'true');
        }
        return;
      }

      if (!e.target.closest('.dropdown-menu')) {
        allMenus.forEach((m) => {
          m.classList.remove('show');
          const t = m.closest('.dropdown')?.querySelector('.dropdown-toggle');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        document.querySelectorAll('.dropdown-menu.show').forEach((m) => {
          m.classList.remove('show');
          const t = m.closest('.dropdown')?.querySelector('.dropdown-toggle');
          if (t) {
            t.setAttribute('aria-expanded', 'false');
            t.focus();
          }
        });
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 3. Accessible Confirmation <dialog>
   * --------------------------------------------------------------------- */
  function initConfirmDialogs() {
    const dialog = document.getElementById('tt-confirm-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const titleEl = dialog.querySelector('[data-confirm-heading]');
    const msgEl = dialog.querySelector('[data-confirm-message]');
    const okBtn = dialog.querySelector('[data-confirm-submit]');
    const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
    let pendingForm = null;

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form || !form.hasAttribute('data-confirm')) return;
      if (form.dataset.confirmed === 'true') {
        form.dataset.confirmed = '';
        return;
      }
      e.preventDefault();
      pendingForm = form;
      if (titleEl) titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
      if (msgEl) msgEl.textContent = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
      if (okBtn) {
        okBtn.textContent = form.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';
        const variant = form.getAttribute('data-confirm-variant') || 'primary';
        okBtn.className = variant === 'danger' ? 'btn-tt btn-tt-danger-solid btn-tt-sm' : 'btn-tt btn-tt-primary btn-tt-sm';
      }
      dialog.showModal();
    });

    if (cancelBtn) {
      cancelBtn.addEventListener('click', () => {
        pendingForm = null;
        dialog.close();
      });
    }

    if (okBtn) {
      okBtn.addEventListener('click', () => {
        const target = pendingForm;
        pendingForm = null;
        dialog.close();
        if (target) {
          target.dataset.confirmed = 'true';
          if (typeof target.requestSubmit === 'function') {
            target.requestSubmit();
          } else {
            target.submit();
          }
        }
      });
    }
  }

  /* ------------------------------------------------------------------------
   * 4. Scoped Filter Tabs (Home Mosaic & Student Dashboard)
   * --------------------------------------------------------------------- */
  function initDiscoveryTabs() {
    const scopeNodes = Array.from(document.querySelectorAll('[data-tab-scope]'));
    const roots = scopeNodes.length ? scopeNodes : [document];

    roots.forEach((root) => {
      const tabs = root.querySelectorAll('[data-filter-tab]');
      const items = root.querySelectorAll('[data-filter-item]');
      if (!tabs.length || !items.length) return;

      const applyFilter = (target) => {
        tabs.forEach((t) => {
          const active = t.getAttribute('data-filter-tab') === target;
          t.classList.toggle('active', active);
          t.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        items.forEach((item) => {
          const type = item.getAttribute('data-filter-type');
          const show = target === 'all' || type === target;
          item.classList.toggle('is-hidden', !show);
          if (show && !prefersReducedMotion()) {
            item.classList.remove('is-filtering-in');
            void item.offsetWidth;
            item.classList.add('is-filtering-in');
          }
        });
      };

      tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
          applyFilter(tab.getAttribute('data-filter-tab') || 'all');
        });
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 4b. Floating Info Guide Popover (! Button)
   * --------------------------------------------------------------------- */
  function initPopovers() {
    const closeAll = (exceptPanel = null) => {
      document.querySelectorAll('[data-popover-panel]').forEach((panel) => {
        if (panel === exceptPanel) return;
        panel.hidden = true;
        const btn = panel.closest('.info-popover-wrap')?.querySelector('[data-popover-toggle]');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
    };

    document.addEventListener('click', (e) => {
      const toggle = e.target.closest('[data-popover-toggle]');
      if (toggle) {
        e.preventDefault();
        const wrap = toggle.closest('.info-popover-wrap');
        const panel = wrap ? wrap.querySelector('[data-popover-panel]') : null;
        if (!panel) return;
        const willOpen = panel.hidden;
        closeAll(panel);
        panel.hidden = !willOpen;
        toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        return;
      }

      if (!e.target.closest('[data-popover-panel]')) {
        closeAll();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeAll();
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 4c. Expandable Rekomendasi Pencocokan Desk Sheet
   * --------------------------------------------------------------------- */
  function setMatchSheetOpen(open) {
    const sheet = document.querySelector('[data-match-sheet]');
    if (!sheet) return;
    const isOpen = Boolean(open);
    sheet.classList.toggle('is-open', isOpen);
    sheet.querySelectorAll('[data-match-sheet-toggle]').forEach((btn) => {
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      const labelEl = btn.querySelector('[data-match-toggle-label]');
      if (labelEl) {
        labelEl.textContent = isOpen ? 'Tutup Rak Pencocokan' : 'Buka Rak Pencocokan';
      }
    });
  }

  function initMatchDeskSheet() {
    const sheet = document.querySelector('[data-match-sheet]');
    if (!sheet) return;

    document.addEventListener('click', (e) => {
      const toggleBtn = e.target.closest('[data-match-sheet-toggle]');
      if (toggleBtn) {
        e.preventDefault();
        setMatchSheetOpen(!sheet.classList.contains('is-open'));
        return;
      }

      const openTrigger = e.target.closest('[data-open-match-sheet]');
      if (openTrigger) {
        setMatchSheetOpen(true);
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 4d. Copy-to-Clipboard Utility (Handover Ref & Partner Contact)
   * --------------------------------------------------------------------- */
  function initCopyButtons() {
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-copy-text]');
      if (!btn) return;
      const text = btn.getAttribute('data-copy-text') || '';
      if (!text) return;

      const markCopied = () => {
        btn.classList.add('is-copied');
        clearTimeout(btn._copyTimer);
        btn._copyTimer = setTimeout(() => {
          btn.classList.remove('is-copied');
        }, 1600);
      };

      if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
        navigator.clipboard.writeText(text).then(markCopied).catch(() => {});
      } else {
        const tmp = document.createElement('textarea');
        tmp.value = text;
        tmp.setAttribute('readonly', '');
        tmp.style.position = 'fixed';
        tmp.style.opacity = '0';
        document.body.appendChild(tmp);
        tmp.select();
        try {
          document.execCommand('copy');
          markCopied();
        } catch (_) {
          // Ignore clipboard refusal
        }
        document.body.removeChild(tmp);
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 5. Item Gallery Thumbnail Switcher
   * --------------------------------------------------------------------- */
  function initGallerySwitcher() {
    const mainImg = document.querySelector('[data-gallery-main], #main-item-img');
    const thumbs = document.querySelectorAll('[data-gallery-thumb]');
    if (!mainImg || !thumbs.length) return;

    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const nextSrc = btn.getAttribute('data-gallery-src');
        if (nextSrc) {
          mainImg.setAttribute('src', nextSrc);
        }
        thumbs.forEach((b) => {
          b.classList.remove('is-active');
          b.setAttribute('aria-current', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-current', 'true');
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 6. Upload Dropzone & Thumbnail Preview
   * --------------------------------------------------------------------- */
  function initUploadPreviews() {
    document.querySelectorAll('[data-upload-input]').forEach((input) => {
      const formScope = input.closest('form') || document;
      const targetSel = input.getAttribute('data-upload-preview');
      const previewBox =
        (targetSel && (formScope.querySelector(targetSel) || document.querySelector(targetSel))) ||
        formScope.querySelector('[data-upload-preview]:not([data-upload-input])');
      const zone = input.closest('.upload-zone');
      const maxFiles = parseInt(input.getAttribute('data-max-files') || '4', 10);
      let stagedFiles = [];

      const syncInputFiles = () => {
        if (typeof DataTransfer === 'undefined') return;
        const dt = new DataTransfer();
        stagedFiles.forEach((f) => dt.items.add(f));
        input.files = dt.files;
      };

      const renderPreviews = () => {
        if (!previewBox) return;
        previewBox.innerHTML = '';
        stagedFiles.forEach((file, idx) => {
          const card = document.createElement('div');
          card.className = 'upload-preview-card';

          const thumbWrap = document.createElement('div');
          thumbWrap.className = 'upload-preview-thumb-wrap';

          const isImage =
            (file.type && file.type.startsWith('image/')) ||
            /\.(png|jpe?g|webp|gif)$/i.test(file.name);

          if (isImage) {
            const img = document.createElement('img');
            img.className = 'upload-preview-img';
            img.alt = file.name;
            const reader = new FileReader();
            reader.onload = (ev) => {
              if (ev.target && typeof ev.target.result === 'string') {
                img.src = ev.target.result;
              }
            };
            reader.readAsDataURL(file);
            thumbWrap.appendChild(img);
          } else {
            const tile = document.createElement('div');
            tile.className = 'upload-preview-pdf-tile';
            tile.innerHTML = '<span>BERKAS</span><span>' + (file.name.split('.').pop() || 'FILE').toUpperCase() + '</span>';
            thumbWrap.appendChild(tile);
          }

          const removeBtn = document.createElement('button');
          removeBtn.type = 'button';
          removeBtn.className = 'upload-preview-remove';
          removeBtn.setAttribute('aria-label', `Hapus ${file.name}`);
          removeBtn.innerHTML = '&times;';
          removeBtn.addEventListener('click', (ev) => {
            ev.preventDefault();
            ev.stopPropagation();
            stagedFiles.splice(idx, 1);
            syncInputFiles();
            renderPreviews();
          });

          thumbWrap.appendChild(removeBtn);
          card.appendChild(thumbWrap);

          const meta = document.createElement('div');
          meta.className = 'upload-preview-meta';
          meta.title = file.name;
          meta.textContent = `${file.name} (${Math.max(1, Math.round(file.size / 1024))} KB)`;
          card.appendChild(meta);
          previewBox.appendChild(card);
        });
      };

      if (zone) {
        zone.addEventListener('click', (e) => {
          if (e.target !== input && !e.target.closest('button')) input.click();
        });
        zone.addEventListener('dragover', (e) => {
          e.preventDefault();
          zone.classList.add('is-dragover');
        });
        ['dragleave', 'drop'].forEach((ev) => {
          zone.addEventListener(ev, () => zone.classList.remove('is-dragover'));
        });
        zone.addEventListener('drop', (e) => {
          if (e.dataTransfer && e.dataTransfer.files.length) {
            e.preventDefault();
            const incoming = Array.from(e.dataTransfer.files);
            if (maxFiles === 1) {
              stagedFiles = incoming.slice(0, 1);
            } else {
              stagedFiles = [...stagedFiles, ...incoming].slice(0, maxFiles);
            }
            syncInputFiles();
            renderPreviews();
          }
        });
      }

      input.addEventListener('change', () => {
        const incoming = Array.from(input.files || []);
        if (!incoming.length) return;
        stagedFiles = maxFiles === 1 ? incoming.slice(0, 1) : incoming.slice(0, maxFiles);
        renderPreviews();
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 7. Live Character Counters & Alert Dismiss & Anti-Double Submit
   * --------------------------------------------------------------------- */
  function initCharCounters() {
    document.querySelectorAll('[data-char-target]').forEach((counter) => {
      const id = counter.getAttribute('data-char-target');
      const min = parseInt(counter.getAttribute('data-char-min') || '0', 10);
      const field = document.getElementById(id);
      if (!field) return;

      const update = () => {
        const len = field.value.length;
        counter.textContent = min > 0 ? `${len} karakter (min ${min})` : `${len} karakter`;
        counter.classList.toggle('is-ok', min > 0 && len >= min);
        counter.classList.toggle('is-warn', min > 0 && len > 0 && len < min);
      };
      field.addEventListener('input', update);
      update();
    });
  }

  function initAlerts() {
    document.querySelectorAll('.alert').forEach((alertEl) => {
      const btn = alertEl.querySelector('.alert-dismiss-btn');
      if (btn) {
        btn.addEventListener('click', () => {
          alertEl.classList.add('is-dismissing');
          setTimeout(() => alertEl.remove(), 200);
        });
      }
      if (alertEl.classList.contains('alert-success')) {
        setTimeout(() => {
          if (document.body.contains(alertEl)) {
            alertEl.classList.add('is-dismissing');
            setTimeout(() => alertEl.remove(), 220);
          }
        }, 6500);
      }
    });
  }

  function initSubmitStates() {
    const resetLoading = () => {
      document.querySelectorAll('button.is-loading').forEach((btn) => {
        btn.classList.remove('is-loading');
        btn.disabled = false;
        if (btn.dataset.origHtml) btn.innerHTML = btn.dataset.origHtml;
      });
    };

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form || form.hasAttribute('data-no-loading')) return;
      if (form.hasAttribute('data-confirm') && form.dataset.confirmed !== 'true') return;
      const btn = form.querySelector('button[type="submit"]:not([data-no-loading])');
      if (!btn || btn.classList.contains('is-loading')) return;
      btn.dataset.origHtml = btn.innerHTML;
      btn.classList.add('is-loading');
      btn.innerHTML = '<span class="tt-spinner" aria-hidden="true"></span><span>Memproses...</span>';
    });

    window.addEventListener('pageshow', (e) => {
      if (e.persisted || document.querySelector('.is-loading')) {
        resetLoading();
      }
    });
  }

  /* ------------------------------------------------------------------------
   * 8. Scroll Navbar + Subtle Hero Cutout Depth Parallax (Desktop Fine Pointer)
   * --------------------------------------------------------------------- */
  function initNavbarAndParallax() {
    const nav = document.querySelector('.app-navbar');
    if (nav) {
      const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 36);
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    const stage = document.querySelector('.collage-stage');
    if (
      stage
      && !prefersReducedMotion()
      && window.matchMedia('(hover: hover) and (pointer: fine)').matches
    ) {
      const cutouts = Array.from(stage.querySelectorAll('.collage-obj[data-parallax-depth]'));
      if (!cutouts.length) return;
      let rafId = null;
      let nx = 0;
      let ny = 0;

      stage.addEventListener('pointermove', (e) => {
        const rect = stage.getBoundingClientRect();
        nx = (e.clientX - rect.left) / rect.width - 0.5;
        ny = (e.clientY - rect.top) / rect.height - 0.5;
        if (rafId) return;
        rafId = requestAnimationFrame(() => {
          rafId = null;
          cutouts.forEach((el) => {
            const depth = parseFloat(el.getAttribute('data-parallax-depth') || '12');
            const rot = el.getAttribute('data-base-rotate') || '0deg';
            el.style.transform = `translate3d(${(nx * depth).toFixed(1)}px, ${(ny * depth).toFixed(1)}px, 0) rotate(${rot})`;
          });
        });
      });

      stage.addEventListener('pointerleave', () => {
        cutouts.forEach((el) => {
          el.style.transform = '';
        });
      });
    }
  }

  /* ------------------------------------------------------------------------
   * 9. Silky Exponential-Glide Wheel Scrolling (Lenis Physics, Universal Mouse/Trackpad)
   * --------------------------------------------------------------------- */
  function initSmoothScroll() {
    document.documentElement.classList.add('is-smooth-scroll');

    let targetY = window.scrollY;
    let currentY = window.scrollY;
    let rafId = null;
    let lastTs = 0;
    let drivingScroll = false;

    const maxScrollY = () =>
      Math.max(0, document.documentElement.scrollHeight - window.innerHeight);

    const hasInnerScrollable = (startEl, deltaY) => {
      let el = startEl;
      while (el && el !== document.body && el !== document.documentElement) {
        if (el instanceof Element) {
          const style = window.getComputedStyle(el);
          const overflowY = style.overflowY;
          if ((overflowY === 'auto' || overflowY === 'scroll') && el.scrollHeight > el.clientHeight + 2) {
            const atTop = el.scrollTop <= 0 && deltaY < 0;
            const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 1 && deltaY > 0;
            if (!atTop && !atBottom) return true;
          }
        }
        el = el.parentElement;
      }
      return false;
    };

    const stopMomentum = () => {
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
      lastTs = 0;
      currentY = window.scrollY;
      targetY = window.scrollY;
      drivingScroll = false;
    };

    const tick = (ts) => {
      if (!lastTs) lastTs = ts;
      const dt = Math.min(0.05, Math.max(0.001, (ts - lastTs) / 1000));
      lastTs = ts;

      // Smooth exponential glide curve (~0.9s silky deceleration tail across 60/120/144Hz)
      const alpha = 1 - Math.exp(-4.6 * dt);
      currentY += (targetY - currentY) * alpha;

      if (Math.abs(targetY - currentY) < 0.25) {
        drivingScroll = true;
        window.scrollTo({ top: targetY, behavior: 'instant' });
        drivingScroll = false;
        rafId = null;
        lastTs = 0;
        return;
      }

      drivingScroll = true;
      window.scrollTo({ top: currentY, behavior: 'instant' });
      drivingScroll = false;
      rafId = requestAnimationFrame(tick);
    };

    window.addEventListener('wheel', (e) => {
      if (e.ctrlKey || e.metaKey || e.altKey || e.defaultPrevented) return;
      if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
      if (hasInnerScrollable(e.target, e.deltaY)) return;

      let step = e.deltaY * 1.45;
      if (e.deltaMode === 1) step *= 36;
      else if (e.deltaMode === 2) step *= window.innerHeight * 0.85;

      if (!rafId) {
        currentY = window.scrollY;
        targetY = window.scrollY;
      }

      targetY = Math.min(maxScrollY(), Math.max(0, targetY + step));
      e.preventDefault();
      if (!rafId) {
        lastTs = 0;
        rafId = requestAnimationFrame(tick);
      }
    }, { passive: false });

    window.addEventListener('scroll', () => {
      if (!drivingScroll && !rafId) {
        currentY = window.scrollY;
        targetY = window.scrollY;
      }
    }, { passive: true });

    window.addEventListener('mousedown', (e) => {
      if (rafId && e.clientX >= document.documentElement.clientWidth - 2) {
        stopMomentum();
      }
    }, { passive: true });

    ['keydown', 'touchstart', 'hashchange'].forEach((ev) => {
      window.addEventListener(ev, () => {
        if (rafId) stopMomentum();
      }, { passive: true });
    });

    const smoothScrollToElement = (el) => {
      if (!el) return;
      if (rafId) stopMomentum();
      const navOffset = 94;
      const top = Math.max(0, el.getBoundingClientRect().top + window.scrollY - navOffset);
      if (prefersReducedMotion()) {
        window.scrollTo({ top, behavior: 'auto' });
        currentY = top;
        targetY = top;
        return;
      }
      window.scrollTo({ top, behavior: 'smooth' });
      currentY = top;
      targetY = top;
    };

    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href*="#"]');
      if (!link || link.hasAttribute('data-bs-toggle')) return;
      const href = link.getAttribute('href') || '';
      if (!href || href === '#') return;

      let parsedUrl = null;
      try {
        parsedUrl = new URL(href, window.location.href);
      } catch (_) {
        return;
      }
      if (
        parsedUrl.pathname !== window.location.pathname ||
        parsedUrl.search !== window.location.search ||
        !parsedUrl.hash
      ) {
        return;
      }

      const targetId = decodeURIComponent(parsedUrl.hash.slice(1));
      if (!targetId) return;
      const targetEl = document.getElementById(targetId);
      if (!targetEl) return;

      e.preventDefault();
      if (link.hasAttribute('data-open-match-sheet') || targetId === 'rekomendasi-pencocokan') {
        setMatchSheetOpen(true);
      }
      smoothScrollToElement(targetEl);
      if (history && history.replaceState) {
        history.replaceState(null, '', parsedUrl.hash);
      }
    });

    if (window.location.hash) {
      const initialId = decodeURIComponent(window.location.hash.slice(1));
      const initialEl = initialId ? document.getElementById(initialId) : null;
      if (initialEl) {
        if (initialId === 'rekomendasi-pencocokan') {
          setMatchSheetOpen(true);
        }
        requestAnimationFrame(() => smoothScrollToElement(initialEl));
      }
    }
  }

  /* ------------------------------------------------------------------------
   * 10. Scroll-Triggered Component Reveals (Visible Staggered Rise & Bloom)
   * --------------------------------------------------------------------- */
  function initScrollReveals() {
    const targets = Array.from(document.querySelectorAll('[data-reveal]'));
    if (!targets.length) return;

    const revealAllNow = () => {
      document.documentElement.classList.remove('js-reveal-ready');
      targets.forEach((el) => el.classList.add('is-revealed'));
    };

    // Respect browser JS availability while keeping scroll reveals functional across desktop OS power settings
    if (typeof IntersectionObserver !== 'function') {
      revealAllNow();
      return;
    }

    // Elements inside the initial fold reveal immediately (including handover seam on tall screens)
    const immediateLine = window.innerHeight * 0.92;
    const pending = [];
    targets.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top <= immediateLine) {
        el.classList.add('is-revealed');
      } else {
        pending.push(el);
      }
    });

    if (!pending.length) return;

    document.documentElement.classList.add('js-reveal-ready');
    void document.documentElement.offsetHeight;

    let userHasScrolled = window.scrollY > 8;

    const revealPendingEligible = () => {
      if (!userHasScrolled) return;
      for (let i = pending.length - 1; i >= 0; i--) {
        const el = pending[i];
        const isHandover = el.getAttribute('data-reveal') === 'handover';
        const cutoff = isHandover ? window.innerHeight * 0.96 : window.innerHeight * 0.88;
        const r = el.getBoundingClientRect();
        if (r.top <= cutoff) {
          el.classList.add('is-revealed');
          io.unobserve(el);
          pending.splice(i, 1);
        }
      }
      if (!pending.length) {
        window.removeEventListener('scroll', onScrollCheck);
      }
    };

    const io = new IntersectionObserver((entries) => {
      if (!userHasScrolled) return;
      entries.forEach((entry) => {
        const top = entry.boundingClientRect.top;
        if (entry.isIntersecting || top < window.innerHeight * 0.90) {
          entry.target.classList.add('is-revealed');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -60px 0px' });

    pending.forEach((el) => io.observe(el));

    const onScrollCheck = () => {
      if (window.scrollY > 8) {
        userHasScrolled = true;
      }
      revealPendingEligible();
    };

    window.addEventListener('scroll', onScrollCheck, { passive: true });
    if (userHasScrolled) {
      revealPendingEligible();
    }
  }

  /* ------------------------------------------------------------------------
   * 13. Catalog Collapsible Advanced Filters
   * --------------------------------------------------------------------- */
  function initFilterDrawers() {
    document.querySelectorAll('[data-filter-drawer-toggle]').forEach((btn) => {
      const targetId = btn.getAttribute('aria-controls');
      const panel = targetId ? document.getElementById(targetId) : null;
      if (!panel) return;
      btn.addEventListener('click', () => {
        const nextOpen = panel.hidden;
        panel.hidden = !nextOpen;
        btn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
        btn.classList.toggle('is-open', nextOpen);
      });
    });
  }

  /* ------------------------------------------------------------------------
   * 14. Zoom-Out Guard (Allows Zoom In Freely, Blocks Zoom Out Past 100%)
   * --------------------------------------------------------------------- */
  function initZoomOutGuard() {
    const STORAGE_KEY = 'tt_base_dpr';
    const readStoredDpr = () => {
      try {
        const val = parseFloat(localStorage.getItem(STORAGE_KEY) || '0');
        return Number.isFinite(val) && val > 0 ? val : 0;
      } catch (_) {
        return 0;
      }
    };
    const saveBaseDpr = (val) => {
      try {
        localStorage.setItem(STORAGE_KEY, String(val));
      } catch (_) {}
    };

    let baseDpr = readStoredDpr();
    if (!baseDpr) {
      baseDpr = window.devicePixelRatio || 1;
      saveBaseDpr(baseDpr);
    }

    const canZoomOut = () => {
      const currentDpr = window.devicePixelRatio || 1;
      const vvScale = window.visualViewport ? window.visualViewport.scale : 1;
      return vvScale > 1.02 || currentDpr > baseDpr + 0.02;
    };

    window.addEventListener('keydown', (e) => {
      if (!(e.ctrlKey || e.metaKey)) return;

      // Pressing Ctrl/Cmd + 0 resets browser zoom to 100%: refresh baseline DPR
      if (e.key === '0' || e.code === 'Digit0' || e.code === 'Numpad0') {
        setTimeout(() => {
          baseDpr = window.devicePixelRatio || 1;
          saveBaseDpr(baseDpr);
        }, 80);
        return;
      }

      if (
        e.key === '-' ||
        e.key === '_' ||
        e.code === 'Minus' ||
        e.code === 'NumpadSubtract'
      ) {
        if (!canZoomOut()) {
          e.preventDefault();
        }
      }
    }, { capture: true });

    window.addEventListener('wheel', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.deltaY > 0 && !canZoomOut()) {
        e.preventDefault();
      }
    }, { passive: false, capture: true });

    window.addEventListener('gesturechange', (e) => {
      if (typeof e.scale === 'number' && e.scale < 1 && !canZoomOut()) {
        e.preventDefault();
      }
    }, { passive: false });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initZoomOutGuard();
    initHeroStagePreloader();
    initDrawers();
    initDropdowns();
    initConfirmDialogs();
    initDiscoveryTabs();
    initPopovers();
    initMatchDeskSheet();
    initCopyButtons();
    initFilterDrawers();
    initGallerySwitcher();
    initUploadPreviews();
    initCharCounters();
    initAlerts();
    initSubmitStates();
    initNavbarAndParallax();
    initSmoothScroll();
    initScrollReveals();
  });
})();
