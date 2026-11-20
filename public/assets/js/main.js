/**
 * TitikTemu — Dashboard Frontend Integration
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Initialize CoreUI Sidebar
  const sidebarEl = document.querySelector('#sidebar');
  if (sidebarEl && window.coreui && window.coreui.Sidebar) {
    window.coreui.Sidebar.getOrCreateInstance(sidebarEl);
  }

  // 2. Sticky header elevation on scroll
  const header = document.querySelector('header.header');
  if (header) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 10) {
        header.classList.add('shadow-sm');
      } else {
        header.classList.remove('shadow-sm');
      }
    }, { passive: true });
  }

  // 3. Auto-dismiss alerts after 5 seconds
  const autoAlerts = document.querySelectorAll('.alert.alert-dismissible');
  autoAlerts.forEach((alert) => {
    setTimeout(() => {
      if (alert && alert.parentNode && window.coreui && window.coreui.Alert) {
        const bsAlert = window.coreui.Alert.getOrCreateInstance(alert);
        bsAlert.close();
      }
    }, 5000);
  });

  // 4. Image Upload Preview
  const imageInput = document.querySelector('#image-input');
  const imagePreview = document.querySelector('#image-preview');
  if (imageInput && imagePreview) {
    imageInput.addEventListener('change', (e) => {
      imagePreview.innerHTML = '';
      const files = Array.from(e.target.files);
      if (files.length > 4) {
        alert('Maksimal 4 gambar yang dapat diunggah.');
        e.target.value = '';
        return;
      }
      files.forEach((file) => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = (event) => {
          const col = document.createElement('div');
          col.className = 'position-relative me-2 mb-2';
          col.innerHTML = `
            <img src="${event.target.result}" class="rounded border" style="width: 80px; height: 60px; object-fit: cover;">
          `;
          imagePreview.appendChild(col);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  // 5. Prevent double form submissions
  const forms = document.querySelectorAll('form');
  forms.forEach((form) => {
    form.addEventListener('submit', () => {
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        setTimeout(() => {
          submitBtn.disabled = true;
        }, 50);
      }
    });
  });
});
