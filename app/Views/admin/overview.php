<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Pusat Kontrol Administrator</h1>
    <p class="text-muted mb-0 small">Pantau metrik operasional kampus, tinjau klaim mendesak, dan awasi audit trail sistem.</p>
  </div>
  <div class="d-flex align-items-center gap-2">
    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill font-mono" style="font-size: 0.76rem;">
      ● MySQL RUNTIME CONNECTED
    </span>
  </div>
</div>

<!-- Bento Operational Statistics (No 4px side-stripes) -->
<div class="bento-grid">
  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Total Seluruh Laporan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= $stats['total'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Arsip barang di database</div>
  </div>

  <div class="bento-card bento-lost">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-lost-text);">Klaim Menunggu</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-lost-accent);"><?= $stats['pending_claims'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Perlu verifikasi segera</div>
  </div>

  <div class="bento-card bento-returned">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-forest);">Selesai Dikembalikan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-forest);"><?= $stats['returned'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Barang kembali ke pemilik</div>
  </div>

  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Pengguna Terdaftar</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
      </div>
    </div>
    <div class="bento-card-number text-primary"><?= $stats['total_users'] ?></div>
    <div class="bento-card-sub font-mono text-muted">Sivitas & administrator</div>
  </div>
</div>

<!-- Pending Claims Section (Top Operational Priority) -->
<div class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <span class="status-chip chip-claim_pending">URGENT</span>
      Pengajuan Klaim yang Perlu Diverifikasi Segera
    </h2>
    <a href="<?= url('/admin/claims.php?status=pending') ?>" class="text-decoration-none small text-primary fw-semibold">
      Lihat Semua Klaim &rarr;
    </a>
  </div>
  <div class="table-responsive">
    <table class="table-modern">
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
              <td>
                <span class="font-mono fw-bold text-primary">#<?= e($pc['reference_code']) ?></span>
                <span class="fw-bold font-display text-dark ms-1"><?= e($pc['report_title']) ?></span>
              </td>
              <td>
                <div class="fw-bold text-dark font-display"><?= e($pc['claimant_name']) ?></div>
                <div class="text-muted small"><?= e($pc['claimant_email']) ?></div>
              </td>
              <td class="text-nowrap small text-muted font-mono"><?= format_datetime($pc['created_at']) ?></td>
              <td class="small text-muted" style="max-width: 250px;">
                <?= e(mb_strimwidth($pc['claim_message'], 0, 75, '...')) ?>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/admin/claim-review.php?id=' . $pc['id']) ?>" class="btn-tactile btn-tactile-primary btn-tactile-sm">
                  Verifikasi Bukti &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-muted small">
              Tidak ada pengajuan klaim yang sedang menunggu verifikasi saat ini.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Recent System Audit Log -->
<div class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="text-primary"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
      Riwayat Aktivitas &amp; Transisi Status Terakhir
    </h2>
    <a href="<?= url('/admin/activity.php') ?>" class="text-decoration-none small text-primary fw-semibold">
      Buka Seluruh Audit Log &rarr;
    </a>
  </div>
  <div class="table-responsive">
    <table class="table-modern">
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
              <td class="font-mono text-muted small text-nowrap"><?= format_datetime($act['created_at']) ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>" class="text-decoration-none text-dark fw-bold font-display">
                  <span class="text-primary font-mono">#<?= e($act['reference_code']) ?></span> - <?= e($act['report_title']) ?>
                </a>
              </td>
              <td>
                <span class="font-mono small text-dark fw-bold">
                  <?= e($act['old_status']) ?> &rarr; <span class="status-chip chip-<?= e($act['new_status']) ?>" style="font-size: 0.68rem; padding: 0.15rem 0.5rem;"><?= e($act['new_status']) ?></span>
                </span>
              </td>
              <td class="small text-muted"><?= e($act['note'] ?: '-') ?></td>
              <td class="small fw-semibold text-dark"><?= e($act['actor_name']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-muted small">Belum ada riwayat aktivitas yang tercatat.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
