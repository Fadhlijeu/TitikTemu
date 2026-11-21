<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Riwayat Aktivitas &amp; Perubahan Status</h1>
    <p class="text-muted mb-0 small">Seluruh perubahan status laporan dicatat secara permanen untuk menjaga akuntabilitas rekonsiliasi barang.</p>
  </div>
</div>

<div class="surface-card mb-4">
  <div class="table-responsive">
    <table class="table-modern">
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
            <td class="font-mono text-muted small text-nowrap"><?= format_datetime($act['created_at']) ?></td>
            <td>
              <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>" class="text-decoration-none text-dark fw-bold font-display">
                <span class="text-primary font-mono">#<?= e($act['reference_code']) ?></span> - <?= e($act['report_title']) ?>
              </a>
            </td>
            <td>
              <span class="font-mono fw-bold small text-dark">
                <?= e($act['old_status']) ?> &rarr; <span class="status-chip chip-<?= e($act['new_status']) ?>" style="font-size: 0.68rem;"><?= e($act['new_status']) ?></span>
              </span>
            </td>
            <td class="small text-muted"><?= e($act['note'] ?: '-') ?></td>
            <td class="small fw-semibold text-dark font-display"><?= e($act['actor_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
