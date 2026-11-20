<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Audit Trail</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Riwayat Aktivitas & Perubahan Status</h1>
  <p style="color: var(--color-ink-light); font-size: 0.92rem;">
    Seluruh perubahan status laporan dicatat secara permanen untuk menjaga akuntabilitas proses rekonsiliasi barang kampus.
  </p>
</div>

<div class="card" style="padding: 1.5rem;">
  <div class="table-wrapper">
    <table class="data-table">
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
            <td style="font-family: var(--font-mono); font-size: 0.78rem;"><?= format_datetime($act['created_at']) ?></td>
            <td>
              <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>">
                <strong>#<?= e($act['reference_code']) ?></strong> - <?= e($act['report_title']) ?>
              </a>
            </td>
            <td>
              <span style="font-size: 0.8rem; font-family: var(--font-mono); font-weight: 700;">
                <?= e($act['old_status']) ?> &rarr; <?= e($act['new_status']) ?>
              </span>
            </td>
            <td style="font-size: 0.85rem; color: var(--color-ink);"><?= e($act['note'] ?: '-') ?></td>
            <td style="font-size: 0.85rem;"><?= e($act['actor_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
