<!-- Top Operational Hub Header -->
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
  <div>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-2 py-1 rounded-pill bg-white border" style="font-size: 0.78rem;">
      <span class="rounded-circle bg-success d-inline-block" style="width: 7px; height: 7px; box-shadow: 0 0 0 2px rgba(35, 138, 91, 0.2);"></span>
      <span class="fw-semibold font-mono text-muted">SISTEM AKTIF &bull; DATABASE KAMPUS</span>
    </div>
    <h1 class="h3 fw-bold text-dark mb-1 font-display">Overview Laporan Barang Kampus</h1>
    <p class="text-muted mb-0" style="font-size: 0.92rem;">
      Pusat rekonsiliasi digital laporan barang hilang dan penemuan barang tercecer di lingkungan sivitas akademika.
    </p>
  </div>

  <div class="d-flex align-items-center gap-2 flex-wrap">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tactile btn-tactile-lost">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
      Lapor Kehilangan
    </a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tactile btn-tactile-primary">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
      Lapor Penemuan
    </a>
    <a href="<?= url('/browse.php') ?>" class="btn-tactile btn-tactile-secondary">
      Katalog Lengkap &rarr;
    </a>
  </div>
</div>

<!-- Bento Metric Cards (No side-stripes, pure typography and tactile depth) -->
<div class="bento-grid">
  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Total Laporan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= $stats['total'] ?></div>
    <div class="bento-card-sub font-mono">Arsip terindeks di sistem</div>
  </div>

  <div class="bento-card bento-lost">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-lost-text);">Barang Hilang</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-lost-accent);"><?= $stats['lost'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Dicari oleh sivitas akademika</div>
  </div>

  <div class="bento-card bento-found">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-found-text);">Barang Temuan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-found-accent);"><?= $stats['found'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Menunggu verifikasi pemilik</div>
  </div>

  <div class="bento-card bento-returned">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-forest);">Selesai Dikembalikan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-forest);"><?= $stats['returned'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Rekonsiliasi tuntas 100%</div>
  </div>
</div>

<!-- Streamlined Search Filter Bar -->
<div class="surface-card p-3 mb-4">
  <form action="<?= url('/browse.php') ?>" method="GET" class="row g-2 align-items-center">
    <div class="col-12 col-md-5">
      <div class="position-relative">
        <input type="text" name="q" class="form-control-modern pe-4" placeholder="Cari nama barang, laptop, tumbler, eiger, kunci motor...">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <select name="type" class="form-select-modern">
        <option value="">Semua Jenis Laporan</option>
        <option value="lost">Barang Hilang (Lost)</option>
        <option value="found">Barang Temuan (Found)</option>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="category" class="form-select-modern">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-2">
      <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center py-2">
        Temukan Barang
      </button>
    </div>
  </form>
</div>

<!-- Main Section: Recent Reports & Audit Stream -->
<div class="row g-4">
  <!-- Left: Recent Reports List -->
  <div class="col-12 col-lg-8">
    <div class="surface-card">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="text-primary"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          Laporan Barang Terbaru
        </h2>
        <a href="<?= url('/browse.php') ?>" class="text-decoration-none small text-primary fw-semibold">
          Lihat Semua (<?= $stats['total'] ?>) &rarr;
        </a>
      </div>

      <div class="table-responsive">
        <table class="table-modern">
          <thead>
            <tr>
              <th>Barang</th>
              <th>Jenis</th>
              <th>Lokasi Kampus</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recentReports)): ?>
              <?php foreach ($recentReports as $rep): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      <img src="<?= asset($rep['primary_image']) ?>" alt="Thumbnail" style="width: 46px; height: 38px; object-fit: cover; border-radius: 8px; border: 1px solid var(--tt-border);">
                      <div>
                        <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="fw-bold text-dark font-display text-decoration-none d-block mb-1">
                          <?= e($rep['title']) ?>
                        </a>
                        <span class="font-mono text-muted" style="font-size: 0.72rem;">#<?= e($rep['reference_code']) ?></span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge-tag <?= $rep['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                      <?= strtoupper($rep['report_type']) ?>
                    </span>
                  </td>
                  <td class="small text-muted"><?= e($rep['location_name']) ?></td>
                  <td class="small text-muted font-mono text-nowrap"><?= format_date($rep['event_date']) ?></td>
                  <td>
                    <span class="status-chip chip-<?= e($rep['status']) ?>">
                      <?= e(str_replace('_', ' ', $rep['status'])) ?>
                    </span>
                  </td>
                  <td class="text-end text-nowrap">
                    <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
                      Detail &rarr;
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted small">
                  Belum ada laporan barang yang terdaftar di dalam sistem.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Right: Activity Pulse & Support Card -->
  <div class="col-12 col-lg-4">
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="text-primary"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          Aktivitas Terkini
        </h2>
      </div>
      <div class="p-0">
        <?php if (!empty($recentActivities)): ?>
          <div class="p-3">
            <?php foreach ($recentActivities as $act): ?>
              <div class="py-2 border-bottom" style="last-child: {border: none;}">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="font-mono text-muted" style="font-size: 0.72rem;"><?= format_datetime($act['created_at']) ?></span>
                  <span class="status-chip chip-<?= e($act['new_status']) ?>" style="font-size: 0.68rem; padding: 0.15rem 0.5rem;">
                    <?= e($act['new_status']) ?>
                  </span>
                </div>
                <div class="small fw-semibold text-dark">
                  <a href="<?= url('/item.php?id=' . $act['report_id']) ?>" class="text-dark text-decoration-none font-display">
                    #<?= e($act['reference_code']) ?> &bull; <?= e($act['report_title']) ?>
                  </a>
                </div>
                <?php if (!empty($act['note'])): ?>
                  <div class="text-muted small mt-1" style="font-size: 0.78rem;"><?= e($act['note']) ?></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="p-4 text-center text-muted small">
            Belum ada log aktivitas status yang tercatat.
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Campus Safe Return Info Card -->
    <div class="surface-card" style="background: var(--tt-surface-muted);">
      <div class="p-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="brand-icon" style="width: 26px; height: 26px; border-radius: 7px; background: var(--tt-forest);">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          </span>
          <h3 class="h6 fw-bold mb-0 text-dark font-display">Verifikasi Aman Kepemilikan</h3>
        </div>
        <p class="text-muted small mb-3">
          Seluruh penyerahan barang temuan diwajibkan mencocokkan ciri khusus rahasia atau bukti pendukung untuk menjamin keamanan kepemilikan sivitas akademika.
        </p>
        <div class="small text-muted font-mono" style="font-size: 0.76rem;">
          Posko Terpadu: Ruang Satpam Lt. 1 Gedung Rektorat
        </div>
      </div>
    </div>
  </div>
</div>
