<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Pusat Kontrol Administrator</h1>
    <p class="tt-muted mb-0 small">Ringkasan laporan, antrean moderasi opsional, dan aktivitas terkini TitikTemu.</p>
  </div>
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <a href="<?= url('/admin/reports.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
      Semua Laporan (<?= (int)($stats['total'] ?? 0) ?>)
    </a>
    <a href="<?= url('/admin/claims.php?status=pending') ?>" class="btn-tt btn-tt-primary btn-tt-sm">
      Antrean Pengajuan (<?= (int)($stats['pending_claims'] ?? 0) ?>)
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
    <div class="bento-card-sub font-mono">Arsip barang tercatat</div>
  </div>

  <div class="bento-card bento-lost">
    <div class="bento-card-header">
      <span class="bento-card-label tt-lost-text">Pengajuan Aktif</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </div>
    </div>
    <div class="bento-card-number tt-lost-text"><?= (int)($stats['pending_claims'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Menunggu tanggapan</div>
  </div>

  <div class="bento-card bento-returned">
    <div class="bento-card-header">
      <span class="bento-card-label tt-found-text">Sudah Dikembalikan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number tt-found-text"><?= (int)($stats['returned'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Kasus tuntas</div>
  </div>

  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Pengguna Terdaftar</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= (int)($stats['total_users'] ?? 0) ?></div>
    <div class="bento-card-sub font-mono">Mahasiswa &amp; admin</div>
  </div>
</div>

<div class="mosaic-story-spread">
  <!-- Pending Claims Priority Queue -->
  <section class="surface-card mb-0" aria-label="Antrean pengajuan serah terima">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">
        <span class="status-chip chip-claim_pending">ANTREAN</span>
        Pengajuan Terbaru
      </h2>
      <a href="<?= url('/admin/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
        Semua Pengajuan &rarr;
      </a>
    </div>
    <?php if (!empty($pendingClaimsList)): ?>
      <div class="ledger-list">
        <?php foreach ($pendingClaimsList as $pc): ?>
          <?php $isOffer = ($pc['interaction_type'] ?? 'claim') === 'found_offer'; ?>
          <div class="ledger-item">
            <div class="ledger-item-main">
              <div class="ledger-item-tags">
                <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                  <?= $isOffer ? 'PENEMUAN' : 'KLAIM MILIK' ?>
                </span>
                <span class="item-card-ref">#<?= e($pc['reference_code']) ?></span>
              </div>
              <div class="ledger-item-title tt-truncate-2" title="<?= e($pc['report_title']) ?>"><?= e($pc['report_title']) ?></div>
              <div class="ledger-item-meta">
                <span><strong><?= e($pc['claimant_name']) ?></strong></span>
                <span>&bull;</span>
                <span class="font-mono"><?= format_datetime($pc['created_at']) ?></span>
              </div>
            </div>
            <div class="ledger-item-actions">
              <a href="<?= url('/admin/claim-review.php?id=' . (int)$pc['id']) ?>" class="btn-tt btn-tt-primary btn-tt-sm">
                Tinjau &rarr;
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="surface-card-body">
        <p class="tt-muted small mb-0 text-center py-3">Tidak ada pengajuan pending saat ini.</p>
      </div>
    <?php endif; ?>
  </section>

  <!-- Recent System Audit Log -->
  <section class="surface-card mb-0" aria-label="Aktivitas transisi status terakhir">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
        Aktivitas Sistem Terakhir
      </h2>
      <a href="<?= url('/admin/activity.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
        Audit Log &rarr;
      </a>
    </div>
    <?php if (!empty($recentActivities)): ?>
      <div class="ledger-list">
        <?php foreach ($recentActivities as $act): ?>
          <div class="ledger-item">
            <div class="ledger-item-main">
              <div class="ledger-item-tags">
                <?= status_badge((string)$act['new_status']) ?>
                <span class="item-card-ref">#<?= e($act['reference_code']) ?></span>
              </div>
              <div class="ledger-item-title">
                <a href="<?= url('/admin/report-detail.php?id=' . (int)$act['report_id']) ?>" class="item-card-title-link tt-truncate-2" title="<?= e($act['report_title']) ?>">
                  <?= e($act['report_title']) ?>
                </a>
              </div>
              <div class="ledger-item-meta">
                <span><?= e($act['actor_name']) ?></span>
                <span>&bull;</span>
                <span class="font-mono"><?= format_datetime($act['created_at']) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="surface-card-body">
        <p class="tt-muted small mb-0 text-center py-3">Belum ada riwayat aktivitas.</p>
      </div>
    <?php endif; ?>
  </section>
</div>
