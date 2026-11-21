<div class="row justify-content-center">
  <div class="col-12 col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h1 class="h3 fw-bold text-dark font-display mb-1">
          <?= $type === 'lost' ? 'Formulir Lapor Barang Hilang' : 'Formulir Lapor Barang Temuan' ?>
        </h1>
        <p class="text-muted small mb-0">Isi data barang secara spesifik untuk mempermudah identifikasi dan pencocokan arsip.</p>
      </div>
      <a href="<?= url('/dashboard.php') ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">&larr; Kembali</a>
    </div>

    <div class="surface-card p-4 p-sm-5 mb-4">
      <form action="<?= url('/report-create.php') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- Type Switcher -->
        <div class="mb-4 p-3 rounded" style="background: var(--tt-surface-muted);">
          <label class="form-label-modern mb-2">Jenis Laporan *</label>
          <div class="d-flex gap-4 flex-wrap">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="report_type" id="type-lost" value="lost" <?= $type === 'lost' ? 'checked' : '' ?> onchange="window.location.href='?type=lost'">
              <label class="form-check-label fw-bold font-display" for="type-lost" style="color: var(--tt-lost-text);">
                Barang Hilang (Mencari Barang)
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="report_type" id="type-found" value="found" <?= $type === 'found' ? 'checked' : '' ?> onchange="window.location.href='?type=found'">
              <label class="form-check-label fw-bold font-display" for="type-found" style="color: var(--tt-found-text);">
                Barang Temuan (Menemukan Barang)
              </label>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="rep-title">Nama Barang / Judul Laporan *</label>
          <input type="text" id="rep-title" name="title" value="<?= e(old('title')) ?>" placeholder="Misal: iPhone 13 Pro Biru Sierra 128GB" class="form-control-modern" required autofocus>
          <div class="small text-muted mt-1">Sebutkan nama barang, jenis, dan model secara jelas.</div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label-modern" for="rep-cat">Kategori Barang *</label>
            <select id="rep-cat" name="category_id" class="form-select-modern" required>
              <option value="">Pilih Kategori...</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                  <?= e($cat['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label-modern" for="rep-loc"><?= $type === 'lost' ? 'Lokasi Terakhir Terlihat *' : 'Lokasi Ditemukan *' ?></label>
            <select id="rep-loc" name="location_id" class="form-select-modern" required>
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
            <label class="form-label-modern" for="rep-date">Tanggal Kejadian *</label>
            <input type="date" id="rep-date" name="event_date" value="<?= e(old('event_date', date('Y-m-d'))) ?>" class="form-control-modern" required>
          </div>
          <div class="col-md-4">
            <label class="form-label-modern" for="rep-time">Perkiraan Waktu</label>
            <input type="time" id="rep-time" name="event_time" value="<?= e(old('event_time')) ?>" class="form-control-modern">
          </div>
          <div class="col-md-4">
            <label class="form-label-modern" for="rep-color">Warna Utama</label>
            <input type="text" id="rep-color" name="color" value="<?= e(old('color')) ?>" placeholder="Misal: Hitam, Biru" class="form-control-modern">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="rep-brand">Merek / Brand Pabrikan</label>
          <input type="text" id="rep-brand" name="brand" value="<?= e(old('brand')) ?>" placeholder="Misal: Apple, Eiger, Asus, Honda" class="form-control-modern">
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="rep-desc">Deskripsi Lengkap *</label>
          <textarea id="rep-desc" name="description" rows="4" class="form-control-modern" placeholder="Jelaskan kondisi fisik barang, lokasi spesifik, dan kronologi singkat..." required><?= e(old('description')) ?></textarea>
        </div>

        <!-- Secret Details Box -->
        <div class="secret-box-modern mb-3">
          <div class="secret-box-header">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <label class="form-label-modern mb-0" style="color: #9a6507;" for="rep-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
          </div>
          <textarea id="rep-secret" name="private_details" rows="2" class="form-control-modern bg-white" placeholder="Misal: Stiker tersembunyi di dalam casing, nomor seri berawalan X, ada goresan kecil di sudut..."><?= e(old('private_details')) ?></textarea>
          <div class="small mt-1" style="color: #8c5d0a;">Catatan ini <strong>TIDAK akan ditampilkan ke publik</strong>. Hanya digunakan oleh Administrator untuk memvalidasi klaim kepemilikan.</div>
        </div>

        <!-- Image Upload -->
        <div class="mb-4">
          <label class="form-label-modern" for="image-input">Unggah Foto Bukti Barang (Maks 4 Gambar, JPG/PNG/WebP)</label>
          <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control-modern" id="image-input">
          <div id="image-preview" class="d-flex gap-2 mt-2 flex-wrap"></div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
          <a href="<?= url('/dashboard.php') ?>" class="btn-tactile btn-tactile-secondary">Batal</a>
          <button type="submit" class="btn-tactile btn-tactile-primary">Publikasikan Laporan</button>
        </div>
      </form>
    </div>
  </div>
</div>
