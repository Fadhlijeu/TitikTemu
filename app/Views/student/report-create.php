<div class="row justify-content-center">
  <div class="col-12 col-lg-9">
    <div class="page-header-actions">
      <div>
        <h1 class="h3 fw-bold font-display mb-1">
          <?= $type === 'lost' ? 'Formulir Lapor Barang Hilang' : 'Formulir Lapor Barang Temuan' ?>
        </h1>
        <p class="tt-muted small mb-0">Lengkapi rincian barang secara akurat untuk mempermudah pencocokan otomatis sistem.</p>
      </div>
      <a href="<?= url('/dashboard.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">&larr; Kembali</a>
    </div>

    <div class="surface-card mb-4">
      <div class="surface-card-body">
        <div class="mb-4">
          <span class="form-label-modern">Jenis Laporan *</span>
          <div class="discovery-filter-tabs" role="navigation" aria-label="Pilih jenis laporan">
            <a href="<?= url('/report-create.php?type=lost') ?>" class="filter-tab text-decoration-none <?= $type === 'lost' ? 'active' : '' ?>">
              Barang Hilang (Mencari Barang)
            </a>
            <a href="<?= url('/report-create.php?type=found') ?>" class="filter-tab text-decoration-none <?= $type === 'found' ? 'active' : '' ?>">
              Barang Temuan (Menemukan Barang)
            </a>
          </div>
        </div>

        <form action="<?= url('/report-create.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="report_type" value="<?= e($type) ?>">

          <div class="mb-3">
            <label class="form-label-modern" for="rep-title">Nama Barang / Judul Laporan *</label>
            <input
              type="text"
              id="rep-title"
              name="title"
              value="<?= e(old('title')) ?>"
              placeholder="Misal: iPhone 13 Pro Biru Sierra 128GB"
              class="form-control-modern"
              minlength="5"
              maxlength="200"
              required
              autofocus
            >
            <div class="form-helper-text">Sebutkan nama barang, model, atau warna utama secara jelas (min 5 karakter).</div>
          </div>

          <div class="form-grid-2 mb-3">
            <div>
              <label class="form-label-modern" for="rep-cat">Kategori Barang *</label>
              <select id="rep-cat" name="category_id" class="form-select-modern" required>
                <option value="">Pilih Kategori...</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int)$cat['id'] ?>" <?= (string)old('category_id') === (string)$cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <label class="form-label-modern" for="rep-loc">
                <?= $type === 'lost' ? 'Lokasi Terakhir Terlihat *' : 'Lokasi Ditemukan *' ?>
              </label>
              <select id="rep-loc" name="location_id" class="form-select-modern" required>
                <option value="">Pilih Lokasi Kampus...</option>
                <?php foreach ($locations as $loc): ?>
                  <option value="<?= (int)$loc['id'] ?>" <?= (string)old('location_id') === (string)$loc['id'] ? 'selected' : '' ?>>
                    <?= e($loc['name']) ?> (<?= e($loc['building']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-grid-3 mb-3">
            <div>
              <label class="form-label-modern" for="rep-date">Tanggal Kejadian *</label>
              <input
                type="date"
                id="rep-date"
                name="event_date"
                value="<?= e(old('event_date', date('Y-m-d'))) ?>"
                class="form-control-modern"
                required
              >
            </div>

            <div>
              <label class="form-label-modern" for="rep-time">Perkiraan Waktu</label>
              <input
                type="time"
                id="rep-time"
                name="event_time"
                value="<?= e(old('event_time')) ?>"
                class="form-control-modern"
              >
            </div>

            <div>
              <label class="form-label-modern" for="rep-color">Warna Utama</label>
              <input
                type="text"
                id="rep-color"
                name="color"
                value="<?= e(old('color')) ?>"
                placeholder="Misal: Hitam, Biru"
                maxlength="60"
                class="form-control-modern"
              >
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="rep-brand">Merek / Brand Pabrikan</label>
            <input
              type="text"
              id="rep-brand"
              name="brand"
              value="<?= e(old('brand')) ?>"
              placeholder="Misal: Apple, Eiger, Asus, Honda"
              maxlength="100"
              class="form-control-modern"
            >
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="rep-desc">Deskripsi Lengkap *</label>
            <textarea
              id="rep-desc"
              name="description"
              rows="4"
              class="form-control-modern"
              placeholder="Jelaskan kondisi fisik barang, lokasi spesifik, dan kronologi singkat..."
              minlength="15"
              required
            ><?= e(old('description')) ?></textarea>
            <div class="form-meta-row">
              <span class="form-helper-text">Minimal 15 karakter agar mudah dicocokkan sistem.</span>
              <span class="form-char-counter" data-char-target="rep-desc" data-char-min="15">0 karakter (min 15)</span>
            </div>
          </div>

          <!-- Private Verification Details Box -->
          <div class="secret-box-modern">
            <div class="secret-box-header">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
              <label class="form-label-modern mb-0" for="rep-secret">Ciri Khusus Rahasia / Kunci Verifikasi (Opsional)</label>
            </div>
            <textarea
              id="rep-secret"
              name="private_details"
              rows="2"
              class="form-control-modern"
              placeholder="Misal: Stiker tersembunyi di dalam casing, nomor seri, isi dompet..."
            ><?= e(old('private_details')) ?></textarea>
            <div class="secret-box-body mt-2">
              Catatan ini <strong>TIDAK ditampilkan ke publik</strong> dan hanya dilihat oleh pembuat laporan &amp; Administrator untuk validasi klaim.
            </div>
          </div>

          <!-- Upload Dropzone -->
          <div class="mb-4">
            <label class="form-label-modern" for="image-input">Unggah Foto Bukti Barang (Maks 4 Gambar, JPG/PNG/WebP)</label>
            <div class="upload-zone">
              <div class="upload-zone-prompt">Pilih atau seret foto barang ke area ini</div>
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
              <div class="form-helper-text">Maksimal 4 berkas gambar (masing-masing maks 5 MB). SVG tidak diizinkan.</div>
            </div>
            <div id="image-preview" class="upload-preview-grid" data-upload-preview></div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/dashboard.php') ?>" class="btn-tt btn-tt-secondary">Batal</a>
            <button type="submit" class="btn-tt btn-tt-primary">Publikasikan Laporan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
