<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Daftar Pengajuan Klaim</h1>
    <p class="text-muted mb-0 small">Verifikasi bukti kepemilikan barang temuan yang diajukan oleh mahasiswa.</p>
  </div>
  <div class="d-flex gap-1 bg-white p-1 rounded-pill border">
    <a href="?status=" class="btn-tactile btn-tactile-sm <?= empty($selectedStatus) ? 'btn-tactile-primary' : 'btn-tactile-secondary border-0' ?>">Semua</a>
    <a href="?status=pending" class="btn-tactile btn-tactile-sm <?= $selectedStatus === 'pending' ? 'btn-tactile-primary' : 'btn-tactile-secondary border-0' ?>">Menunggu</a>
    <a href="?status=approved" class="btn-tactile btn-tactile-sm <?= $selectedStatus === 'approved' ? 'btn-tactile-primary' : 'btn-tactile-secondary border-0' ?>">Disetujui</a>
    <a href="?status=rejected" class="btn-tactile btn-tactile-sm <?= $selectedStatus === 'rejected' ? 'btn-tactile-primary' : 'btn-tactile-secondary border-0' ?>">Ditolak</a>
  </div>
</div>

<div class="surface-card mb-4">
  <div class="table-responsive">
    <table class="table-modern">
      <thead>
        <tr>
          <th>ID</th>
          <th>Barang Temuan Terkait</th>
          <th>Pemohon Klaim</th>
          <th>Tanggal Klaim</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($claims)): ?>
          <?php foreach ($claims as $c): ?>
            <tr>
              <td class="font-mono fw-bold text-muted">#<?= $c['id'] ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $c['report_id']) ?>" class="fw-bold font-display text-dark text-decoration-none">
                  #<?= e($c['reference_code']) ?> <?= e($c['report_title']) ?>
                </a>
              </td>
              <td>
                <div class="fw-bold text-dark font-display"><?= e($c['claimant_name']) ?></div>
                <div class="text-muted small"><?= e($c['claimant_email']) ?></div>
              </td>
              <td class="small text-muted font-mono text-nowrap"><?= format_datetime($c['created_at']) ?></td>
              <td>
                <span class="status-chip chip-<?= e($c['status']) ?>">
                  <?= e(str_replace('_', ' ', $c['status'])) ?>
                </span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
                  Verifikasi Detail &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted small">Tidak ada data klaim pada filter ini.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
