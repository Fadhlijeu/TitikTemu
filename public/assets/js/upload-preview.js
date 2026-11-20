/**
 * TitikTemu 2.0 — Enhanced Image Upload Drag & Drop Preview
 */

document.addEventListener('DOMContentLoaded', () => {
  const fileInput = document.getElementById('image-input');
  const previewContainer = document.getElementById('image-preview');

  if (!fileInput || !previewContainer) return;

  fileInput.addEventListener('change', () => {
    previewContainer.innerHTML = '';
    const files = Array.from(fileInput.files);

    if (files.length > 4) {
      alert('Maksimal 4 gambar yang dapat diunggah per laporan.');
      fileInput.value = '';
      return;
    }

    files.forEach(file => {
      if (file.size > 5 * 1024 * 1024) {
        alert(`File ${file.name} melebihi batas ukuran maksimal 5 MB.`);
        return;
      }

      if (!file.type.startsWith('image/')) {
        alert(`File ${file.name} bukan merupakan format gambar yang valid.`);
        return;
      }

      const reader = new FileReader();
      reader.onload = (e) => {
        const thumb = document.createElement('div');
        thumb.style.position = 'relative';
        thumb.style.width = '90px';
        thumb.style.height = '68px';
        thumb.style.borderRadius = '6px';
        thumb.style.overflow = 'hidden';
        thumb.style.border = '1px solid #dcd8cc';
        thumb.style.boxShadow = '0 2px 6px rgba(0,0,0,0.06)';

        const img = document.createElement('img');
        img.src = e.target.result;
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.objectFit = 'cover';

        thumb.appendChild(img);
        previewContainer.appendChild(thumb);
      };
      reader.readAsDataURL(file);
    });
  });
});
