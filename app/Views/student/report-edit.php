<div style="max-width: 780px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Edit Data Arsip</span>
    <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Edit Laporan: <?= e($report['title']) ?></h1>
  </div>

  <div class="card" style="padding: 2rem;">
    <form action="<?= url('/report-edit.php') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $report['id'] ?>">

      <div class="form-group">
        <label class="form-label">Nama Barang / Judul Laporan *</label>
        <input type="text" name="title" value="<?= e($report['title']) ?>" class="form-control" required>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
          <label class="form-label">Kategori Barang *</label>
          <select name="category_id" class="form-control" required>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= $report['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Lokasi Kampus *</label>
          <select name="location_id" class="form-control" required>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= $loc['id'] ?>" <?= $report['location_id'] == $loc['id'] ? 'selected' : '' ?>>
                <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
        <div class="form-group">
          <label class="form-label">Tanggal Kejadian *</label>
          <input type="date" name="event_date" value="<?= e($report['event_date']) ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label class="form-label">Perkiraan Waktu</label>
          <input type="time" name="event_time" value="<?= e($report['event_time']) ?>" class="form-control">
        </div>

        <div class="form-group">
          <label class="form-label">Warna Utama</label>
          <input type="text" name="color" value="<?= e($report['color']) ?>" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Merek / Pabrikan</label>
        <input type="text" name="brand" value="<?= e($report['brand']) ?>" class="form-control">
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi Lengkap *</label>
        <textarea name="description" class="form-control" required><?= e($report['description']) ?></textarea>
      </div>

      <div class="form-group" style="background: #fff8e1; border: 1px solid #ffe082; padding: 1.25rem; border-radius: var(--radius-sm);">
        <label class="form-label" style="color: #b78103;">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
        <textarea name="private_details" class="form-control" style="background: #ffffff;"><?= e($report['private_details'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Tambah Foto Tambahan (Opsional, JPG/PNG/WebP)</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control">
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border-subtle);">
        <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
