<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Daftar Pengajuan Klaim</h1>
    <p class="text-secondary mb-0 small">Verifikasi bukti kepemilikan barang temuan yang diajukan mahasiswa.</p>
  </div>
  <div class="btn-group btn-group-sm">
    <a href="?status=" class="btn <?= empty($selectedStatus) ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
    <a href="?status=pending" class="btn <?= $selectedStatus === 'pending' ? 'btn-primary' : 'btn-outline-secondary' ?>">Menunggu</a>
    <a href="?status=approved" class="btn <?= $selectedStatus === 'approved' ? 'btn-primary' : 'btn-outline-secondary' ?>">Disetujui</a>
    <a href="?status=rejected" class="btn <?= $selectedStatus === 'rejected' ? 'btn-primary' : 'btn-outline-secondary' ?>">Ditolak</a>
  </div>
</div>

<div class="card mb-4">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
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
              <td class="font-monospace fw-bold text-secondary">#<?= $c['id'] ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $c['report_id']) ?>" class="fw-semibold text-dark text-decoration-none">
                  #<?= e($c['reference_code']) ?> <?= e($c['report_title']) ?>
                </a>
              </td>
              <td>
                <div class="fw-semibold text-dark"><?= e($c['claimant_name']) ?></div>
                <div class="text-secondary small"><?= e($c['claimant_email']) ?></div>
              </td>
              <td class="small text-secondary text-nowrap"><?= format_datetime($c['created_at']) ?></td>
              <td><?= status_badge($c['status']) ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-3 fw-semibold" style="font-size: 0.78rem;">
                  Verifikasi Detail &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-secondary small">Tidak ada data klaim pada filter ini.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
