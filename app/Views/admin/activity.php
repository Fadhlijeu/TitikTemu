<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Riwayat Aktivitas & Perubahan Status</h1>
    <p class="text-secondary mb-0 small">Seluruh perubahan status laporan dicatat secara permanen untuk menjaga akuntabilitas rekonsiliasi barang.</p>
  </div>
</div>

<div class="card mb-4">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Waktu Log</th>
          <th>Laporan Terkait</th>
          <th>Status Lama &rarr; Baru</th>
          <th>Catatan Tindakan</th>
          <th>Aktor / Pelaku</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($activities as $act): ?>
          <tr>
            <td class="font-monospace text-secondary small text-nowrap"><?= format_datetime($act['created_at']) ?></td>
            <td>
              <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>" class="text-decoration-none text-dark fw-semibold">
                <span class="text-primary font-monospace">#<?= e($act['reference_code']) ?></span> - <?= e($act['report_title']) ?>
              </a>
            </td>
            <td>
              <span class="font-monospace fw-bold small text-dark">
                <?= e($act['old_status']) ?> &rarr; <?= e($act['new_status']) ?>
              </span>
            </td>
            <td class="small text-secondary"><?= e($act['note'] ?: '-') ?></td>
            <td class="small fw-semibold text-dark"><?= e($act['actor_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
