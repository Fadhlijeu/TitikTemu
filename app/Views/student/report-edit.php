<div class="row justify-content-center">
  <div class="col-12 col-lg-9">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Edit Laporan #<?= e($report['reference_code']) ?></span>
        <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="text-decoration-none small text-secondary">&larr; Kembali ke Barang</a>
      </div>
      <div class="card-body p-4">
        <form action="<?= url('/report-edit.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $report['id'] ?>">

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="edit-title">Nama Barang / Judul Laporan *</label>
            <input type="text" id="edit-title" name="title" value="<?= e($report['title']) ?>" class="form-control" required>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary" for="edit-cat">Kategori Barang *</label>
              <select id="edit-cat" name="category_id" class="form-select" required>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= $cat['id'] ?>" <?= $report['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary" for="edit-loc">Lokasi Kampus *</label>
              <select id="edit-loc" name="location_id" class="form-select" required>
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
              <label class="form-label small fw-semibold text-secondary" for="edit-date">Tanggal Kejadian *</label>
              <input type="date" id="edit-date" name="event_date" value="<?= e($report['event_date']) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-secondary" for="edit-time">Perkiraan Waktu</label>
              <input type="time" id="edit-time" name="event_time" value="<?= e($report['event_time']) ?>" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-secondary" for="edit-color">Warna Utama</label>
              <input type="text" id="edit-color" name="color" value="<?= e($report['color']) ?>" class="form-control">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="edit-brand">Merek / Pabrikan</label>
            <input type="text" id="edit-brand" name="brand" value="<?= e($report['brand']) ?>" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="edit-desc">Deskripsi Lengkap *</label>
            <textarea id="edit-desc" name="description" rows="4" class="form-control" required><?= e($report['description']) ?></textarea>
          </div>

          <!-- Secret Details -->
          <div class="secret-details-box mb-3">
            <label class="form-label fw-bold mb-1" style="color: #925c04;" for="edit-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
            <textarea id="edit-secret" name="private_details" rows="2" class="form-control bg-white"><?= e($report['private_details'] ?? '') ?></textarea>
          </div>

          <!-- Image Upload -->
          <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary" for="image-input">Tambah Foto Lampiran (Opsional, JPG/PNG/WebP)</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control" id="image-input">
            <div id="image-preview" class="d-flex gap-2 mt-2 flex-wrap"></div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
