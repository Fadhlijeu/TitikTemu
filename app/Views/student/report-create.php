<div style="max-width: 800px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Formulir Laporan Baru</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">
      <?= $type === 'lost' ? 'Lapor Kehilangan Barang' : 'Lapor Penemuan Barang' ?>
    </h1>
    <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.5rem; line-height: 1.5;">
      Pastikan informasi diisi seakurat mungkin untuk memudahkan proses identifikasi dan rekonsiliasi barang di kampus.
    </p>
  </div>

  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 2rem);">
    <form action="<?= url('/report-create.php') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <!-- Type Switcher -->
      <div class="form-group" style="margin-bottom: 1.75rem;">
        <label class="form-label">Jenis Laporan</label>
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
          <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="radio" name="report_type" value="lost" <?= $type === 'lost' ? 'checked' : '' ?> onchange="window.location.href='?type=lost'">
            <span><strong>Barang Hilang</strong> (Saya mencari barang saya)</span>
          </label>
          <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="radio" name="report_type" value="found" <?= $type === 'found' ? 'checked' : '' ?> onchange="window.location.href='?type=found'">
            <span><strong>Barang Temuan</strong> (Saya menemukan barang orang lain)</span>
          </label>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="report-title">Nama Barang / Judul Laporan *</label>
        <input type="text" id="report-title" name="title" value="<?= e(old('title')) ?>" placeholder="Misal: iPhone 13 Pro Biru Sierra 128GB" class="form-control" required>
        <div class="form-hint">Sebutkan nama barang dengan jelas, merek, dan model.</div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label class="form-label" for="report-category">Kategori Barang *</label>
          <select id="report-category" name="category_id" class="form-control" required>
            <option value="">Pilih Kategori...</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="report-location"><?= $type === 'lost' ? 'Lokasi Terakhir Terlihat *' : 'Lokasi Ditemukan *' ?></label>
          <select id="report-location" name="location_id" class="form-control" required>
            <option value="">Pilih Lokasi Kampus...</option>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= $loc['id'] ?>" <?= old('location_id') == $loc['id'] ? 'selected' : '' ?>>
                <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-grid-3">
        <div class="form-group">
          <label class="form-label" for="report-date">Tanggal Kejadian *</label>
          <input type="date" id="report-date" name="event_date" value="<?= e(old('event_date', date('Y-m-d'))) ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="report-time">Perkiraan Waktu</label>
          <input type="time" id="report-time" name="event_time" value="<?= e(old('event_time')) ?>" class="form-control">
        </div>

        <div class="form-group">
          <label class="form-label" for="report-color">Warna Utama</label>
          <input type="text" id="report-color" name="color" value="<?= e(old('color')) ?>" placeholder="Misal: Hitam, Biru" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="report-brand">Merek / Pabrikan</label>
        <input type="text" id="report-brand" name="brand" value="<?= e(old('brand')) ?>" placeholder="Misal: Apple, Eiger, Asus, Honda" class="form-control">
      </div>

      <div class="form-group">
        <label class="form-label" for="report-desc">Deskripsi Lengkap *</label>
        <textarea id="report-desc" name="description" class="form-control" placeholder="Jelaskan kondisi fisik barang, lokasi spesifik (nomor meja/ruangan), dan kronologi singkat..." required><?= e(old('description')) ?></textarea>
      </div>

      <!-- Private Characteristics Box -->
      <div class="secret-details-box">
        <label class="form-label" for="report-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
        <textarea id="report-secret" name="private_details" class="form-control" style="background-color: var(--tt-surface);" placeholder="Misal: Stiker tersembunyi di dalam casing, nomor seri berawalan X, ada bekas goresan kecil di sudut..."><?= e(old('private_details')) ?></textarea>
        <div class="form-hint" style="color: #8c6008; margin-top: 0.5rem;">
          Catatan ini <strong>TIDAK akan ditampilkan ke publik</strong>. Hanya digunakan oleh Administrator untuk memvalidasi klaim kepemilikan.
        </div>
      </div>

      <!-- Image Upload Section -->
      <div class="form-group">
        <label class="form-label" for="image-input">Unggah Foto Barang (Maksimal 4 Gambar, JPG/PNG/WebP, Maks 5MB)</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control" id="image-input">
        <div id="image-preview" style="display: flex; gap: 0.75rem; margin-top: 0.75rem; flex-wrap: wrap;"></div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--tt-border-subtle); flex-wrap: wrap;">
        <a href="<?= url('/dashboard.php') ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Kirim & Publikasikan Laporan</button>
      </div>
    </form>
  </div>
</div>

<script src="<?= asset('js/upload-preview.js') ?>"></script>
