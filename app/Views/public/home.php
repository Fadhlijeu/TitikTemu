<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Overview</h1>
    <p class="text-secondary mb-0 small">Ringkasan laporan barang hilang dan temuan di lingkungan kampus.</p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-warning text-dark fw-semibold btn-sm">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
      Lapor Barang Hilang
    </a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-success text-white fw-semibold btn-sm">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
      Lapor Barang Temuan
    </a>
    <a href="<?= url('/browse.php') ?>" class="btn btn-outline-secondary fw-semibold btn-sm">
      Jelajah Katalog &rarr;
    </a>
  </div>
</div>

<!-- Statistics Widgets (Actual SQL values) -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="widget-stat">
      <div class="widget-stat-number"><?= $stats['total'] ?></div>
      <div class="widget-stat-label">Total Laporan</div>
      <svg class="widget-stat-icon text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #d99a32;">
      <div class="widget-stat-number" style="color: #b06000;"><?= $stats['lost'] ?></div>
      <div class="widget-stat-label">Barang Hilang</div>
      <svg class="widget-stat-icon text-warning" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #285b49;">
      <div class="widget-stat-number" style="color: #285b49;"><?= $stats['found'] ?></div>
      <div class="widget-stat-label">Barang Temuan</div>
      <svg class="widget-stat-icon text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #23865a;">
      <div class="widget-stat-number" style="color: #23865a;"><?= $stats['returned'] ?></div>
      <div class="widget-stat-label">Selesai Kembali</div>
      <svg class="widget-stat-icon text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
  </div>
</div>

<!-- Search Filter Card -->
<div class="card mb-4">
  <div class="card-body p-3">
    <form action="<?= url('/browse.php') ?>" method="GET" class="row g-2 align-items-center">
      <div class="col-12 col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-light border-end-0">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </span>
          <input type="text" name="q" class="form-control form-control-sm border-start-0 ps-0" placeholder="Cari nama barang, laptop, tumbler, kunci, eiger...">
        </div>
      </div>
      <div class="col-6 col-md-3">
        <select name="type" class="form-select form-select-sm">
          <option value="">Semua Jenis Laporan</option>
          <option value="lost">Barang Hilang</option>
          <option value="found">Barang Temuan</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="category" class="form-select form-select-sm">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-2">
        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Cari Barang</button>
      </div>
    </form>
  </div>
</div>

<div class="row g-4">
  <!-- Left: Recent Reports Table -->
  <div class="col-12 col-lg-8">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Laporan Terbaru</span>
        <a href="<?= url('/browse.php') ?>" class="text-decoration-none small text-primary fw-semibold">Lihat Semua &rarr;</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Barang</th>
              <th>Jenis</th>
              <th>Lokasi</th>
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
                    <div class="d-flex align-items-center gap-2">
                      <img src="<?= asset($rep['primary_image']) ?>" alt="Thumbnail" class="rounded border" style="width: 44px; height: 34px; object-fit: cover;">
                      <div>
                        <div class="fw-semibold text-dark">
                          <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="text-decoration-none text-dark"><?= e($rep['title']) ?></a>
                        </div>
                        <span class="text-secondary font-monospace small" style="font-size: 0.72rem;">#<?= e($rep['reference_code']) ?></span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge <?= $rep['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                      <?= strtoupper($rep['report_type']) ?>
                    </span>
                  </td>
                  <td class="small text-secondary"><?= e($rep['location_name']) ?></td>
                  <td class="small text-secondary text-nowrap"><?= format_date($rep['event_date']) ?></td>
                  <td><?= status_badge($rep['status']) ?></td>
                  <td class="text-end text-nowrap">
                    <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">
                      Rincian
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-4 text-secondary small">Belum ada laporan barang di dalam sistem.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Right: Recent Activities / Audit Trail -->
  <div class="col-12 col-lg-4">
    <div class="card mb-4">
      <div class="card-header">
        <span>Aktivitas Status Terakhir</span>
      </div>
      <div class="card-body p-0">
        <?php if (!empty($recentActivities)): ?>
          <ul class="list-group list-group-flush small">
            <?php foreach ($recentActivities as $act): ?>
              <li class="list-group-item py-3">
                <div class="d-flex justify-content-between align-items-start mb-1">
                  <span class="font-monospace text-secondary" style="font-size: 0.72rem;"><?= format_datetime($act['created_at']) ?></span>
                  <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.68rem;">
                    <?= e($act['new_status']) ?>
                  </span>
                </div>
                <div class="fw-semibold text-dark">
                  <a href="<?= url('/item.php?id=' . $act['report_id']) ?>" class="text-decoration-none text-dark">
                    #<?= e($act['reference_code']) ?> <?= e($act['report_title']) ?>
                  </a>
                </div>
                <?php if (!empty($act['note'])): ?>
                  <div class="text-secondary mt-1" style="font-size: 0.78rem;"><?= e($act['note']) ?></div>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <div class="p-4 text-center text-secondary small">
            Belum ada riwayat aktivitas status tercatat.
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Quick Help Card -->
    <div class="card bg-light border">
      <div class="card-body p-3">
        <h6 class="fw-bold mb-2">Pusat Bantuan Kampus</h6>
        <p class="text-secondary small mb-2">
          Barang temuan yang diserahkan ke pos keamanan atau fakultas akan diverifikasi terlebih dahulu sebelum dikembalikan kepada pemilik sah.
        </p>
        <div class="small">
          <span class="fw-semibold">Kontak Keamanan:</span> Posko Terpadu Lt. 1 Rektorat
        </div>
      </div>
    </div>
  </div>
</div>
