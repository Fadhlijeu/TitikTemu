<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">
      <?= $type === 'lost' ? 'Formulir Lapor Barang Hilang' : 'Formulir Lapor Barang Temuan' ?>
    </h1>
    <p class="tt-muted small mb-0">Lengkapi rincian barang secara akurat untuk mempermudah pencocokan otomatis sistem.</p>
  </div>
  <a href="<?= url('/dashboard.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">&larr; Kembali</a>
</div>

<div class="row justify-content-center">
  <div class="col-12 col-lg-9 col-xl-8">
    <div class="evidence-desk-card mb-4">
      <div class="evidence-desk-topbar">
        <div class="d-flex align-items-center gap-2">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
          <span class="fw-bold font-display">Formulir Pencatatan Barang Kampus</span>
        </div>
        <span class="evidence-desk-stamp"><?= $type === 'lost' ? 'HILANG / LOST' : 'TEMUAN / FOUND' ?></span>
      </div>

      <div class="surface-card-body">
        <form action="<?= url('/report-create.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="report_type" value="<?= e($type) ?>">

          <div class="form-section-block">
            <div class="form-section-head form-section-head--between">
              <div class="form-section-head-main">
                <span class="form-section-step" aria-hidden="true">01</span>
                <h2 class="form-section-title">Mode Laporan &amp; Identitas Barang</h2>
              </div>

              <div class="info-popover-wrap">
                <button
                  type="button"
                  class="info-popover-btn"
                  data-popover-toggle
                  aria-expanded="false"
                  aria-controls="report-guide-popover"
                  aria-label="Panduan pengisian dan verifikasi serah terima"
                >
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                  <span>Panduan</span>
                </button>
                <div id="report-guide-popover" class="info-popover-panel" data-popover-panel hidden role="region" aria-label="Panduan pengisian laporan">
                  <div class="d-flex align-items-center justify-content-between gap-2">
                    <strong class="font-display small">Panduan Serah Terima</strong>
                    <span class="badge-tag badge-neutral">Antar Mahasiswa</span>
                  </div>
                  <ol class="info-popover-list">
                    <li><strong>Pisahkan Detail Rahasia:</strong> Jangan tulis kode PIN, isi dompet, atau stiker khusus di deskripsi publik &mdash; simpan di Brankas Langkah 03.</li>
                    <li><strong>Foto Jelas &amp; Terang:</strong> Hindari memotret langsung nomor identitas pribadi atau kartu sensitif.</li>
                    <li><strong>Serah Terima Langsung:</strong> Setujui pengajuan di sistem, lalu janjian bertemu di kampus dan saling konfirmasi selesai tanpa posko terpusat.</li>
                  </ol>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <span class="form-label-modern">Jenis Laporan *</span>
              <div class="discovery-filter-tabs discovery-filter-tabs--segmented" role="navigation" aria-label="Pilih jenis laporan">
                <a href="<?= url('/report-create.php?type=lost') ?>" class="filter-tab text-decoration-none <?= $type === 'lost' ? 'active' : '' ?>">
                  Barang Hilang (Mencari Barang)
                </a>
                <a href="<?= url('/report-create.php?type=found') ?>" class="filter-tab text-decoration-none <?= $type === 'found' ? 'active' : '' ?>">
                  Barang Temuan (Menemukan Barang)
                </a>
              </div>
            </div>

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

            <div class="form-grid-2">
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
        </div>

        <div class="form-section-block">
          <div class="form-section-head">
            <span class="form-section-step" aria-hidden="true">02</span>
            <h2 class="form-section-title">Waktu, Ciri Fisik &amp; Kronologi</h2>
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

          <div>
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
        </div>

        <div class="form-section-block">
          <div class="form-section-head">
            <span class="form-section-step" aria-hidden="true">03</span>
            <h2 class="form-section-title">Brankas Verifikasi Rahasia</h2>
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
              Catatan ini <strong>TIDAK ditampilkan ke publik</strong> dan hanya dilihat oleh Anda sebagai pelapor untuk mencocokkan pengajuan serah terima.
            </div>
          </div>
        </div>

        <div class="form-section-block">
          <div class="form-section-head">
            <span class="form-section-step" aria-hidden="true">04</span>
            <h2 class="form-section-title">Unggah Foto Bukti Visual</h2>
          </div>

          <!-- Upload Dropzone -->
          <div>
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
