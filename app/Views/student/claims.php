<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Riwayat Pengajuan Klaim</h1>
    <p class="text-secondary mb-0 small">Pantau status verifikasi barang temuan yang Anda klaim.</p>
  </div>
  <a href="<?= url('/browse.php?type=found') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
    Cari Barang Temuan Lainnya &rarr;
  </a>
</div>

<div class="card mb-4">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Barang Temuan Terkait</th>
          <th>Waktu Pengajuan</th>
          <th>Penjelasan Klaim</th>
          <th>Status Verifikasi</th>
          <th>Catatan Administrator</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($claims)): ?>
          <?php foreach ($claims as $cl): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark">
                  <a href="<?= url('/item.php?id=' . $cl['report_id']) ?>" class="text-decoration-none text-dark"><?= e($cl['report_title']) ?></a>
                </div>
                <span class="text-secondary font-monospace small" style="font-size: 0.72rem;">#<?= e($cl['reference_code']) ?></span>
              </td>
              <td class="text-nowrap small text-secondary"><?= format_datetime($cl['created_at']) ?></td>
              <td class="small text-secondary" style="max-width: 260px;">
                <?= e(mb_strimwidth($cl['claim_message'], 0, 80, '...')) ?>
              </td>
              <td><?= status_badge($cl['status']) ?></td>
              <td class="small text-dark">
                <?= e($cl['review_note'] ?: 'Sedang dalam antrean review admin...') ?>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/item.php?id=' . $cl['report_id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">
                  Lihat Barang
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-5 text-secondary small">
              <p class="mb-2">Anda belum pernah mengajukan klaim kepemilikan barang temuan.</p>
              <a href="<?= url('/browse.php?type=found') ?>" class="btn btn-sm btn-outline-primary">Lihat Katalog Barang Temuan</a>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
