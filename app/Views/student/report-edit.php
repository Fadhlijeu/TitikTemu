<div class="row justify-content-center">
  <div class="col-12 col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h1 class="h3 fw-bold text-dark font-display mb-1">Edit Laporan #<?= e($report['reference_code']) ?></h1>
        <p class="text-muted small mb-0">Perbarui rincian informasi laporan barang yang Anda buat.</p>
      </div>
      <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">&larr; Kembali</a>
    </div>

    <div class="surface-card p-4 p-sm-5 mb-4">
      <form action="<?= url('/report-edit.php') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $report['id'] ?>">

        <div class="mb-3">
          <label class="form-label-modern" for="edit-title">Nama Barang / Judul Laporan *</label>
          <input type="text" id="edit-title" name="title" value="<?= e($report['title']) ?>" class="form-control-modern" required>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label-modern" for="edit-cat">Kategori Barang *</label>
            <select id="edit-cat" name="category_id" class="form-select-modern" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $report['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                  <?= e($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label-modern" for="edit-loc">Lokasi Kampus *</label>
            <select id="edit-loc" name="location_id" class="form-select-modern" required>
              <?php foreach ($locations as $loc): ?>
                <option value="<?= $loc['id'] ?>" <?= $report['location_id'] == $loc['id'] ? 'selected' : '' ?>>
                  <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label-modern" for="edit-date">Tanggal Kejadian *</label>
            <input type="date" id="edit-date" name="event_date" value="<?= e($report['event_date']) ?>" class="form-control-modern" required>
          </div>
          <div class="col-md-4">
            <label class="form-label-modern" for="edit-time">Perkiraan Waktu</label>
            <input type="time" id="edit-time" name="event_time" value="<?= e($report['event_time']) ?>" class="form-control-modern">
          </div>
          <div class="col-md-4">
            <label class="form-label-modern" for="edit-color">Warna Utama</label>
            <input type="text" id="edit-color" name="color" value="<?= e($report['color']) ?>" class="form-control-modern">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="edit-brand">Merek / Brand Pabrikan</label>
          <input type="text" id="edit-brand" name="brand" value="<?= e($report['brand']) ?>" class="form-control-modern">
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="edit-desc">Deskripsi Lengkap *</label>
          <textarea id="edit-desc" name="description" rows="4" class="form-control-modern" required><?= e($report['description']) ?></textarea>
        </div>

        <!-- Secret Details Box -->
        <div class="secret-box-modern mb-3">
          <div class="secret-box-header">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <label class="form-label-modern mb-0" style="color: #9a6507;" for="edit-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
          </div>
          <textarea id="edit-secret" name="private_details" rows="2" class="form-control-modern bg-white"><?= e($report['private_details'] ?? '') ?></textarea>
        </div>

        <!-- Image Upload -->
        <div class="mb-4">
          <label class="form-label-modern" for="image-input">Tambah Foto Lampiran (Opsional, JPG/PNG/WebP)</label>
          <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control-modern" id="image-input">
          <div id="image-preview" class="d-flex gap-2 mt-2 flex-wrap"></div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
          <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn-tactile btn-tactile-secondary">Batal</a>
          <button type="submit" class="btn-tactile btn-tactile-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
