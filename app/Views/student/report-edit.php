<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Edit Laporan #<?= e($report['reference_code']) ?></h1>
    <p class="tt-muted small mb-0">Perbarui rincian informasi laporan barang yang Anda buat.</p>
  </div>
  <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">&larr; Kembali</a>
</div>

<div class="row justify-content-center">
  <div class="col-12 col-lg-9 col-xl-8">
    <div class="evidence-desk-card mb-4">
      <div class="evidence-desk-topbar">
        <span class="fw-bold font-display">Revisi Berkas Laporan</span>
        <span class="evidence-desk-stamp">#<?= e($report['reference_code']) ?></span>
      </div>

      <div class="surface-card-body">
        <form action="<?= url('/report-edit.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$report['id'] ?>">

          <div class="form-section-block">
            <div class="form-section-head form-section-head--between">
              <div class="form-section-head-main">
                <span class="form-section-step" aria-hidden="true">01</span>
                <h2 class="form-section-title">Identitas &amp; Kategori Barang</h2>
              </div>

              <div class="info-popover-wrap">
                <button
                  type="button"
                  class="info-popover-btn"
                  data-popover-toggle
                  aria-expanded="false"
                  aria-controls="edit-guide-popover"
                  aria-label="Catatan penyuntingan laporan"
                >
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                  <span>Detail</span>
                </button>
                <div id="edit-guide-popover" class="info-popover-panel" data-popover-panel hidden role="region" aria-label="Catatan revisi laporan">
                  <div class="d-flex align-items-center justify-content-between gap-2">
                    <strong class="font-display small">Catatan Revisi Laporan</strong>
                    <span class="badge-tag badge-neutral">Audit</span>
                  </div>
                  <ol class="info-popover-list">
                    <li><strong>Pencocokan Otomatis:</strong> Perubahan kategori, warna, atau judul langsung memperbarui skor kecocokan.</li>
                    <li><strong>Ciri Rahasia Terlindungi:</strong> Isi Brankas Verifikasi tetap tidak ditampilkan kepada publik.</li>
                  </ol>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label-modern" for="edit-title">Nama Barang / Judul Laporan *</label>
              <input
                type="text"
                id="edit-title"
                name="title"
                value="<?= e(old('title', (string)$report['title'])) ?>"
                class="form-control-modern"
                minlength="5"
                maxlength="200"
                required
              >
            </div>

            <div class="form-grid-2">
              <div>
                <label class="form-label-modern" for="edit-cat">Kategori Barang *</label>
                <select id="edit-cat" name="category_id" class="form-select-modern" required>
                  <?php $selCat = (string)old('category_id', (string)$report['category_id']); ?>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= $selCat === (string)$cat['id'] ? 'selected' : '' ?>>
                      <?= e($cat['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label class="form-label-modern" for="edit-loc">Lokasi Kampus *</label>
                <select id="edit-loc" name="location_id" class="form-select-modern" required>
                  <?php $selLoc = (string)old('location_id', (string)$report['location_id']); ?>
                  <?php foreach ($locations as $loc): ?>
                    <option value="<?= (int)$loc['id'] ?>" <?= $selLoc === (string)$loc['id'] ? 'selected' : '' ?>>
                      <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">02</span>
              <h2 class="form-section-title">Waktu, Ciri Fisik &amp; Kronologi</h2>
            </div>

            <div class="form-grid-3 mb-3">
              <div>
                <label class="form-label-modern" for="edit-date">Tanggal Kejadian *</label>
                <input
                  type="date"
                  id="edit-date"
                  name="event_date"
                  value="<?= e(old('event_date', (string)$report['event_date'])) ?>"
                  class="form-control-modern"
                  required
                >
              </div>
              <div>
                <label class="form-label-modern" for="edit-time">Perkiraan Waktu</label>
                <?php
                $rawTime = (string)old('event_time', (string)($report['event_time'] ?? ''));
                $formattedTime = strlen($rawTime) >= 5 ? substr($rawTime, 0, 5) : $rawTime;
                ?>
                <input
                  type="time"
                  id="edit-time"
                  name="event_time"
                  value="<?= e($formattedTime) ?>"
                  class="form-control-modern"
                >
              </div>
              <div>
                <label class="form-label-modern" for="edit-color">Warna Utama</label>
                <input
                  type="text"
                  id="edit-color"
                  name="color"
                  value="<?= e(old('color', (string)($report['color'] ?? ''))) ?>"
                  maxlength="60"
                  class="form-control-modern"
                >
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label-modern" for="edit-brand">Merek / Brand Pabrikan</label>
              <input
                type="text"
                id="edit-brand"
                name="brand"
                value="<?= e(old('brand', (string)($report['brand'] ?? ''))) ?>"
                maxlength="100"
                class="form-control-modern"
              >
            </div>

            <div>
              <label class="form-label-modern" for="edit-desc">Deskripsi Lengkap *</label>
              <textarea
                id="edit-desc"
                name="description"
                rows="4"
                class="form-control-modern"
                minlength="15"
                required
              ><?= e(old('description', (string)$report['description'])) ?></textarea>
              <div class="form-meta-row">
                <span class="form-helper-text">Minimal 15 karakter agar mudah dicocokkan sistem.</span>
                <span class="form-char-counter" data-char-target="edit-desc" data-char-min="15">0 karakter (min 15)</span>
              </div>
            </div>
          </div>

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">03</span>
              <h2 class="form-section-title">Brankas Verifikasi Rahasia</h2>
            </div>

            <div class="secret-box-modern">
              <div class="secret-box-header">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                <label class="form-label-modern mb-0" for="edit-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
              </div>
              <textarea id="edit-secret" name="private_details" rows="2" class="form-control-modern"><?= e(old('private_details', (string)($report['private_details'] ?? ''))) ?></textarea>
            </div>
          </div>

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">04</span>
              <h2 class="form-section-title">Kelola Lampiran Foto</h2>
            </div>

            <?php if (!empty($report['images'])): ?>
              <div class="mb-3">
                <span class="form-label-modern">Foto Saat Ini (Centang untuk menghapus)</span>
                <div class="upload-preview-grid">
                  <?php foreach ($report['images'] as $img): ?>
                    <label class="upload-preview-card">
                      <img src="<?= asset($img['image_path']) ?>" alt="Lampiran <?= e($report['title']) ?>" class="upload-preview-img">
                      <span class="small tt-muted d-inline-flex align-items-center gap-1">
                        <input type="checkbox" name="delete_images[]" value="<?= (int)$img['id'] ?>">
                        Hapus
                      </span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <div>
              <label class="form-label-modern" for="image-input">Tambah Foto Lampiran Baru (Maks Total 4 Gambar, JPG/PNG/WebP)</label>
              <div class="upload-zone">
                <div class="upload-zone-prompt">Pilih atau seret foto baru ke area ini</div>
                <input
                  type="file"
                  name="images[]"
                  multiple
                  accept="image/jpeg,image/png,image/webp"
                  class="form-control-modern"
                  id="image-input"
                  data-upload-input
                  data-max-files="4"
                  data-max-size-mb="5"
                  data-upload-preview="#image-preview"
                >
                <div class="form-helper-text">Maksimal 4 berkas total per laporan. SVG tidak diizinkan.</div>
              </div>
              <div id="image-preview" class="upload-preview-grid" data-upload-preview></div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary">Batal</a>
            <button type="submit" class="btn-tt btn-tt-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
