<div style="max-width: 800px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Edit Data Arsip</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Edit Laporan: <?= e($report['title']) ?></h1>
  </div>

  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 2rem);">
    <form action="<?= url('/report-edit.php') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $report['id'] ?>">

      <div class="form-group">
        <label class="form-label" for="edit-title">Nama Barang / Judul Laporan *</label>
        <input type="text" id="edit-title" name="title" value="<?= e($report['title']) ?>" class="form-control" required>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label class="form-label" for="edit-category">Kategori Barang *</label>
          <select id="edit-category" name="category_id" class="form-control" required>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= $report['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="edit-location">Lokasi Kampus *</label>
          <select id="edit-location" name="location_id" class="form-control" required>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= $loc['id'] ?>" <?= $report['location_id'] == $loc['id'] ? 'selected' : '' ?>>
                <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-grid-3">
        <div class="form-group">
          <label class="form-label" for="edit-date">Tanggal Kejadian *</label>
          <input type="date" id="edit-date" name="event_date" value="<?= e($report['event_date']) ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="edit-time">Perkiraan Waktu</label>
          <input type="time" id="edit-time" name="event_time" value="<?= e($report['event_time']) ?>" class="form-control">
        </div>

        <div class="form-group">
          <label class="form-label" for="edit-color">Warna Utama</label>
          <input type="text" id="edit-color" name="color" value="<?= e($report['color']) ?>" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="edit-brand">Merek / Pabrikan</label>
        <input type="text" id="edit-brand" name="brand" value="<?= e($report['brand']) ?>" class="form-control">
      </div>

      <div class="form-group">
        <label class="form-label" for="edit-desc">Deskripsi Lengkap *</label>
        <textarea id="edit-desc" name="description" class="form-control" required><?= e($report['description']) ?></textarea>
      </div>

      <!-- Private Characteristics Box -->
      <div class="secret-details-box">
        <label class="form-label" for="edit-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
        <textarea id="edit-secret" name="private_details" class="form-control" style="background-color: var(--tt-surface);"><?= e($report['private_details'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="image-input">Tambah Foto Tambahan (Opsional, JPG/PNG/WebP)</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control" id="image-input">
        <div id="image-preview" style="display: flex; gap: 0.75rem; margin-top: 0.75rem; flex-wrap: wrap;"></div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--tt-border-subtle); flex-wrap: wrap;">
        <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script src="<?= asset('js/upload-preview.js') ?>"></script>
