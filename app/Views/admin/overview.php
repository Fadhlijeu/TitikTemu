<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Pusat Kontrol Administrator</h1>
    <p class="tt-muted mb-0 small">Pantau metrik operasional kampus, tinjau klaim mendesak, dan awasi audit trail sistem.</p>
  </div>
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <span class="admin-status-pill">
      MySQL Runtime Connected
    </span>
    <a href="<?= url('/admin/claims.php?status=pending') ?>" class="btn-tt btn-tt-primary btn-tt-sm">
      Antrean Verifikasi (<?= (int)($stats['pending_claims'] ?? 0) ?>)
    </a>
  </div>
</div>

<!-- Operational Statistics Grid -->
<div class="bento-grid">
  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Total Laporan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= (int)($stats['total'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Arsip barang di database</div>
  </div>

  <div class="bento-card bento-lost">
    <div class="bento-card-header">
      <span class="bento-card-label tt-lost-text">Klaim Menunggu</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </div>
    </div>
    <div class="bento-card-number tt-lost-text"><?= (int)($stats['pending_claims'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Perlu verifikasi segera</div>
  </div>

  <div class="bento-card bento-returned">
    <div class="bento-card-header">
      <span class="bento-card-label tt-found-text">Selesai Dikembalikan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number tt-found-text"><?= (int)($stats['returned'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Barang kembali ke pemilik</div>
  </div>

  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Pengguna Terdaftar</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= (int)($stats['total_users'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Sivitas &amp; administrator</div>
  </div>
</div>

<!-- Pending Claims Priority Queue -->
<section class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <span class="status-chip chip-claim_pending">PRIORITAS</span>
      Pengajuan Klaim Menunggu Verifikasi
    </h2>
    <a href="<?= url('/admin/claims.php?status=pending') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
      Lihat Semua Klaim &rarr;
    </a>
  </div>
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Barang Temuan</th>
          <th>Pemohon Klaim</th>
          <th>Waktu Pengajuan</th>
          <th>Penjelasan Singkat</th>
          <th class="text-end">Aksi Verifikasi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($pendingClaimsList)): ?>
          <?php foreach ($pendingClaimsList as $pc): ?>
            <tr>
              <td data-label="Barang Temuan">
                <span class="item-card-ref">#<?= e($pc['reference_code']) ?></span>
                <div class="fw-bold font-display"><?= e($pc['report_title']) ?></div>
              </td>
              <td data-label="Pemohon">
                <div class="fw-bold font-display"><?= e($pc['claimant_name']) ?></div>
                <div class="tt-muted small"><?= e($pc['claimant_email']) ?></div>
              </td>
              <td class="text-nowrap small tt-muted font-mono" data-label="Waktu"><?= format_datetime($pc['created_at']) ?></td>
              <td class="small tt-muted tt-prose" data-label="Ringkasan">
                <?= e(mb_strimwidth((string)$pc['claim_message'], 0, 80, '...')) ?>
              </td>
              <td class="text-end text-nowrap" data-label="Aksi">
                <a href="<?= url('/admin/claim-review.php?id=' . (int)$pc['id']) ?>" class="btn-tt btn-tt-primary btn-tt-sm">
                  Verifikasi Bukti &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 tt-muted small">
              Tidak ada pengajuan klaim yang sedang menunggu verifikasi saat ini.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Recent System Audit Log -->
<section class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
      Riwayat Aktivitas &amp; Transisi Status Terakhir
    </h2>
    <a href="<?= url('/admin/activity.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
      Buka Audit Log &rarr;
    </a>
  </div>
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Waktu Log</th>
          <th>Laporan Terkait</th>
          <th>Perubahan Status</th>
          <th>Catatan Tindakan</th>
          <th>Pelaku / Aktor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($recentActivities)): ?>
          <?php foreach ($recentActivities as $act): ?>
            <tr>
              <td class="font-mono tt-muted small text-nowrap" data-label="Waktu"><?= format_datetime($act['created_at']) ?></td>
              <td data-label="Laporan">
                <a href="<?= url('/admin/report-detail.php?id=' . (int)$act['report_id']) ?>" class="item-card-title-link fw-bold font-display">
                  <span class="item-card-ref">#<?= e($act['reference_code']) ?></span> &ndash; <?= e($act['report_title']) ?>
                </a>
              </td>
              <td data-label="Transisi">
                <span class="font-mono small tt-muted"><?= e($act['old_status']) ?> &rarr;</span>
                <?= status_badge((string)$act['new_status']) ?>
              </td>
              <td class="small tt-muted" data-label="Catatan"><?= e($act['note'] ?: '-') ?></td>
              <td class="small fw-semibold" data-label="Aktor"><?= e($act['actor_name']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 tt-muted small">Belum ada riwayat aktivitas yang tercatat.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
