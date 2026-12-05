<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Daftar Pengajuan Serah Terima</h1>
    <p class="tt-muted mb-0 small">Pantau dan moderasi (opsional) klaim maupun konfirmasi penemuan antar mahasiswa.</p>
  </div>
  <div class="discovery-filter-tabs" role="navigation" aria-label="Filter status serah terima">
    <a href="?status=" class="filter-tab text-decoration-none <?= empty($selectedStatus) ? 'active' : '' ?>">Semua</a>
    <a href="?status=pending" class="filter-tab text-decoration-none <?= $selectedStatus === 'pending' ? 'active' : '' ?>">Menunggu Tanggapan</a>
    <a href="?status=handover_pending" class="filter-tab text-decoration-none <?= $selectedStatus === 'handover_pending' ? 'active' : '' ?>">Siap Serah Terima</a>
    <a href="?status=approved" class="filter-tab text-decoration-none <?= $selectedStatus === 'approved' ? 'active' : '' ?>">Selesai</a>
    <a href="?status=rejected" class="filter-tab text-decoration-none <?= $selectedStatus === 'rejected' ? 'active' : '' ?>">Ditolak</a>
    <a href="?status=cancelled" class="filter-tab text-decoration-none <?= $selectedStatus === 'cancelled' ? 'active' : '' ?>">Dibatalkan</a>
  </div>
</div>

<div class="surface-card mb-4">
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Laporan &amp; Jenis</th>
          <th>Pemohon / Penemu</th>
          <th>Tanggal Pengajuan</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($claims)): ?>
          <?php foreach ($claims as $c): ?>
            <?php $isOffer = ($c['interaction_type'] ?? 'claim') === 'found_offer'; ?>
            <tr>
              <td class="font-mono fw-bold tt-muted" data-label="ID">#<?= (int)$c['id'] ?></td>
              <td data-label="Laporan">
                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                  <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                    <?= $isOffer ? 'PENEMUAN' : 'KLAIM' ?>
                  </span>
                </div>
                <a href="<?= url('/admin/report-detail.php?id=' . (int)$c['report_id']) ?>" class="fw-bold font-display item-card-title-link">
                  #<?= e($c['reference_code']) ?> <?= e($c['report_title']) ?>
                </a>
              </td>
              <td data-label="Pemohon">
                <div class="fw-bold font-display"><?= e($c['claimant_name']) ?></div>
                <div class="tt-muted small"><?= e($c['claimant_email']) ?></div>
              </td>
              <td class="small tt-muted font-mono text-nowrap" data-label="Tanggal"><?= format_datetime($c['created_at']) ?></td>
              <td data-label="Status"><?= status_badge((string)$c['status']) ?></td>
              <td class="text-end text-nowrap" data-label="Aksi">
                <a href="<?= url('/admin/claim-review.php?id=' . (int)$c['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                  Verifikasi Detail &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="p-4">
              <div class="empty-state">
                <h2 class="empty-state-title">Tidak Ada Data Klaim</h2>
                <p class="empty-state-desc mb-0">Tidak ditemukan pengajuan klaim pada status filter yang dipilih.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
