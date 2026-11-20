<div style="max-width: 780px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Formulir Laporan Baru</span>
    <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">
      <?= $type === 'lost' ? 'Lapor Kehilangan Barang' : 'Lapor Penemuan Barang' ?>
    </h1>
    <p style="color: var(--color-ink-light); font-size: 0.92rem;">
      Pastikan informasi diisi seakurat mungkin untuk memudahkan proses identifikasi dan rekonsiliasi barang di kampus.
    </p>
  </div>

  <div class="card" style="padding: 2rem;">
    <form action="<?= url('/report-create.php') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <!-- Type Switcher -->
      <div class="form-group" style="margin-bottom: 1.75rem;">
        <label class="form-label">Jenis Laporan</label>
        <div style="display: flex; gap: 1rem;">
          <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="radio" name="report_type" value="lost" <?= $type === 'lost' ? 'checked' : '' ?> onchange="window.location.href='?type=lost'">
            <strong>Barang Hilang</strong> (Saya mencari barang saya)
          </label>
          <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="radio" name="report_type" value="found" <?= $type === 'found' ? 'checked' : '' ?> onchange="window.location.href='?type=found'">
            <strong>Barang Temuan</strong> (Saya menemukan barang orang lain)
          </label>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Nama Barang / Judul Laporan *</label>
        <input type="text" name="title" value="<?= e(old('title')) ?>" placeholder="Misal: iPhone 13 Pro Biru Sierra 128GB" class="form-control" required>
        <div class="form-hint">Sebutkan nama barang dengan jelas, merek, dan model.</div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
          <label class="form-label">Kategori Barang *</label>
          <select name="category_id" class="form-control" required>
            <option value="">Pilih Kategori...</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label"><?= $type === 'lost' ? 'Lokasi Terakhir Terlihat *' : 'Lokasi Ditemukan *' ?></label>
          <select name="location_id" class="form-control" required>
            <option value="">Pilih Lokasi Kampus...</option>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= $loc['id'] ?>" <?= old('location_id') == $loc['id'] ? 'selected' : '' ?>>
                <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
        <div class="form-group">
          <label class="form-label">Tanggal Kejadian *</label>
          <input type="date" name="event_date" value="<?= e(old('event_date', date('Y-m-d'))) ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label class="form-label">Perkiraan Waktu</label>
          <input type="time" name="event_time" value="<?= e(old('event_time')) ?>" class="form-control">
        </div>

        <div class="form-group">
          <label class="form-label">Warna Utama</label>
          <input type="text" name="color" value="<?= e(old('color')) ?>" placeholder="Misal: Hitam, Biru" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Merek / Pabrikan</label>
        <input type="text" name="brand" value="<?= e(old('brand')) ?>" placeholder="Misal: Apple, Eiger, Asus, Honda" class="form-control">
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi Lengkap *</label>
        <textarea name="description" class="form-control" placeholder="Jelaskan kondisi fisik barang, lokasi spesifik (nomor meja/ruangan), dan kronologi singkat..." required><?= e(old('description')) ?></textarea>
      </div>

      <div class="form-group" style="background: #fff8e1; border: 1px solid #ffe082; padding: 1.25rem; border-radius: var(--radius-sm);">
        <label class="form-label" style="color: #b78103;">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
        <textarea name="private_details" class="form-control" style="background: #ffffff;" placeholder="Misal: Stiker tersembunyi di dalam casing, nomor seri berawalan X, ada bekas goresan kecil di sudut..."><?= e(old('private_details')) ?></textarea>
        <div class="form-hint" style="color: #795548;">
          Catatan ini <strong>TIDAK akan ditampilkan ke publik</strong>. Hanya digunakan oleh Administrator untuk memvalidasi klaim kepemilikan.
        </div>
      </div>

      <!-- Image Upload Section -->
      <div class="form-group">
        <label class="form-label">Unggah Foto Barang (Maksimal 4 Gambar, JPG/PNG/WebP, Maks 5MB)</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/svg+xml" class="form-control" id="image-input">
        <div id="image-preview" style="display: flex; gap: 0.75rem; margin-top: 0.75rem; flex-wrap: wrap;"></div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border-subtle);">
        <a href="<?= url('/dashboard.php') ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Kirim & Publikasikan Laporan</button>
      </div>
    </form>
  </div>
</div>

<script src="<?= asset('js/upload-preview.js') ?>"></script>
