<div class="row justify-content-center">
  <div class="col-12 col-lg-9">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><?= $type === 'lost' ? 'Formulir Lapor Barang Hilang' : 'Formulir Lapor Barang Temuan' ?></span>
        <a href="<?= url('/dashboard.php') ?>" class="text-decoration-none small text-secondary">&larr; Kembali ke Dashboard</a>
      </div>
      <div class="card-body p-4">
        <form action="<?= url('/report-create.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <!-- Type Switcher -->
          <div class="mb-4">
            <label class="form-label fw-semibold small text-secondary">Jenis Laporan</label>
            <div class="d-flex gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="report_type" id="type-lost" value="lost" <?= $type === 'lost' ? 'checked' : '' ?> onchange="window.location.href='?type=lost'">
                <label class="form-check-label fw-semibold" for="type-lost">Barang Hilang (Mencari Barang)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="report_type" id="type-found" value="found" <?= $type === 'found' ? 'checked' : '' ?> onchange="window.location.href='?type=found'">
                <label class="form-check-label fw-semibold" for="type-found">Barang Temuan (Menemukan Barang)</label>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="rep-title">Nama Barang / Judul Laporan *</label>
            <input type="text" id="rep-title" name="title" value="<?= e(old('title')) ?>" placeholder="Misal: iPhone 13 Pro Biru Sierra 128GB" class="form-control" required>
            <div class="form-text small">Sebutkan nama barang, jenis, dan model secara jelas.</div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary" for="rep-cat">Kategori Barang *</label>
              <select id="rep-cat" name="category_id" class="form-select" required>
                <option value="">Pilih Kategori...</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold text-secondary" for="rep-loc"><?= $type === 'lost' ? 'Lokasi Terakhir Terlihat *' : 'Lokasi Ditemukan *' ?></label>
              <select id="rep-loc" name="location_id" class="form-select" required>
                <option value="">Pilih Lokasi Kampus...</option>
                <?php foreach ($locations as $loc): ?>
                  <option value="<?= $loc['id'] ?>" <?= old('location_id') == $loc['id'] ? 'selected' : '' ?>>
                    <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-secondary" for="rep-date">Tanggal Kejadian *</label>
              <input type="date" id="rep-date" name="event_date" value="<?= e(old('event_date', date('Y-m-d'))) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-secondary" for="rep-time">Perkiraan Waktu</label>
              <input type="time" id="rep-time" name="event_time" value="<?= e(old('event_time')) ?>" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold text-secondary" for="rep-color">Warna Utama</label>
              <input type="text" id="rep-color" name="color" value="<?= e(old('color')) ?>" placeholder="Misal: Hitam, Biru" class="form-control">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="rep-brand">Merek / Pabrikan</label>
            <input type="text" id="rep-brand" name="brand" value="<?= e(old('brand')) ?>" placeholder="Misal: Apple, Eiger, Asus, Honda" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="rep-desc">Deskripsi Lengkap *</label>
            <textarea id="rep-desc" name="description" rows="4" class="form-control" placeholder="Jelaskan kondisi fisik barang, lokasi spesifik, dan kronologi singkat..." required><?= e(old('description')) ?></textarea>
          </div>

          <!-- Secret Details -->
          <div class="secret-details-box mb-3">
            <label class="form-label fw-bold mb-1" style="color: #925c04;" for="rep-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
            <textarea id="rep-secret" name="private_details" rows="2" class="form-control bg-white" placeholder="Misal: Stiker tersembunyi di dalam casing, nomor seri berawalan X, ada goresan kecil di sudut..."><?= e(old('private_details')) ?></textarea>
            <div class="form-text small" style="color: #795548;">Catatan ini <strong>TIDAK akan ditampilkan ke publik</strong>. Hanya digunakan oleh Administrator untuk memvalidasi klaim kepemilikan.</div>
          </div>

          <!-- Image Upload -->
          <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary" for="image-input">Unggah Foto Barang (Maks 4 Gambar, JPG/PNG/WebP, Maks 5MB)</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control" id="image-input">
            <div id="image-preview" class="d-flex gap-2 mt-2 flex-wrap"></div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/dashboard.php') ?>" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">Publikasikan Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
