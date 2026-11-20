<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Pusat Kontrol Administrator</h1>
    <p class="text-secondary mb-0 small">Pantau metrik operasional, moderasi laporan, dan verifikasi klaim barang terpusat.</p>
  </div>
</div>

<!-- Operational Statistics Widgets -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="widget-stat">
      <div class="widget-stat-number"><?= $stats['total'] ?></div>
      <div class="widget-stat-label">Total Seluruh Laporan</div>
      <svg class="widget-stat-icon text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #cc4c4c;">
      <div class="widget-stat-number" style="color: #cc4c4c;"><?= $stats['pending_claims'] ?></div>
      <div class="widget-stat-label">Klaim Menunggu Verifikasi</div>
      <svg class="widget-stat-icon text-danger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #23865a;">
      <div class="widget-stat-number" style="color: #23865a;"><?= $stats['returned'] ?></div>
      <div class="widget-stat-label">Barang Selesai Dikembalikan</div>
      <svg class="widget-stat-icon text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #4789c8;">
      <div class="widget-stat-number" style="color: #4789c8;"><?= $stats['total_users'] ?></div>
      <div class="widget-stat-label">Pengguna Terdaftar</div>
      <svg class="widget-stat-icon text-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
    </div>
  </div>
</div>

<!-- Pending Claims Section (Highest Priority) -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="d-flex align-items-center gap-2">
      <span class="badge bg-danger p-1 rounded-circle" style="width: 8px; height: 8px;"></span>
      Pengajuan Klaim yang Perlu Diverifikasi Segera
    </span>
    <a href="<?= url('/admin/claims.php?status=pending') ?>" class="text-decoration-none small text-primary fw-semibold">Lihat Semua Klaim &rarr;</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Barang Temuan</th>
          <th>Pemohon Klaim</th>
          <th>Waktu Pengajuan</th>
          <th>Penjelasan Singkat</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($pendingClaimsList)): ?>
          <?php foreach ($pendingClaimsList as $pc): ?>
            <tr>
              <td>
                <span class="fw-bold font-monospace text-primary">#<?= e($pc['reference_code']) ?></span>
                <span class="fw-semibold text-dark ms-1"><?= e($pc['report_title']) ?></span>
              </td>
              <td>
                <div class="fw-semibold text-dark"><?= e($pc['claimant_name']) ?></div>
                <div class="text-secondary small"><?= e($pc['claimant_email']) ?></div>
              </td>
              <td class="text-nowrap small text-secondary"><?= format_datetime($pc['created_at']) ?></td>
              <td class="small text-secondary" style="max-width: 250px;">
                <?= e(mb_strimwidth($pc['claim_message'], 0, 75, '...')) ?>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/admin/claim-review.php?id=' . $pc['id']) ?>" class="btn btn-sm btn-primary py-1 px-3 fw-semibold">
                  Verifikasi Bukti &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-secondary small">
              Tidak ada pengajuan klaim yang sedang menunggu verifikasi saat ini.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Recent System Audit Log -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Riwayat Aktivitas & Perubahan Status Terakhir</span>
    <a href="<?= url('/admin/activity.php') ?>" class="text-decoration-none small text-primary fw-semibold">Lihat Seluruh Log &rarr;</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Laporan Terkait</th>
          <th>Perubahan Status</th>
          <th>Catatan</th>
          <th>Aktor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($recentActivities)): ?>
          <?php foreach ($recentActivities as $act): ?>
            <tr>
              <td class="font-monospace small text-secondary text-nowrap"><?= format_datetime($act['created_at']) ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>" class="text-decoration-none text-dark fw-semibold">
                  #<?= e($act['reference_code']) ?> <?= e($act['report_title']) ?>
                </a>
              </td>
              <td>
                <span class="badge bg-light text-dark border font-monospace">
                  <?= e($act['old_status']) ?> &rarr; <?= e($act['new_status']) ?>
                </span>
              </td>
              <td class="small text-secondary"><?= e($act['note'] ?: '-') ?></td>
              <td class="small text-dark fw-semibold"><?= e($act['actor_name']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-secondary small">Belum ada aktivitas tercatat.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
