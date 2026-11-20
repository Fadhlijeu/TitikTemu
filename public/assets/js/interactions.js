/**
 * TitikTemu 2.0 — UI Interactions & Micro-Interactions
 */

export function initInteractions() {
  // 1. Auto-dismiss flash alerts
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.4s var(--tt-ease-out), transform 0.4s var(--tt-ease-out)';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-6px)';
      setTimeout(() => alert.remove(), 400);
    }, 6000);
  });

  // 2. Prevent accidental double form submissions
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', function() {
      const submitBtn = this.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        setTimeout(() => {
          submitBtn.disabled = true;
          submitBtn.style.opacity = '0.7';
          submitBtn.style.cursor = 'not-allowed';
        }, 50);
      }
    });
  });

  // 3. Mobile Filter Drawer / Accordion Toggle on browse.php
  const filterToggleBtn = document.getElementById('filter-mobile-toggle');
  const filterPanel = document.getElementById('filter-panel');
  if (filterToggleBtn && filterPanel) {
    filterToggleBtn.addEventListener('click', () => {
      const isExpanded = filterPanel.classList.toggle('is-open');
      filterToggleBtn.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
      filterToggleBtn.querySelector('.filter-toggle-text').textContent = isExpanded ? 'Tutup Filter' : 'Buka Filter Pencarian';
    });
  }
}
