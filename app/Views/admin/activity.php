<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Audit Trail</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Riwayat Aktivitas & Perubahan Status</h1>
    <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.4rem;">
      Seluruh perubahan status laporan dicatat secara permanen untuk menjaga akuntabilitas proses rekonsiliasi barang kampus.
    </p>
  </div>
</div>

<div class="card reveal-fade-up" style="padding: 1.5rem;">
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
            <td style="font-family: var(--tt-font-mono); font-size: 0.78rem; white-space: nowrap;"><?= format_datetime($act['created_at']) ?></td>
            <td>
              <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>" style="text-decoration: none; color: var(--tt-ink);">
                <strong style="color: var(--tt-forest);">#<?= e($act['reference_code']) ?></strong> - <?= e($act['report_title']) ?>
              </a>
            </td>
            <td>
              <span style="font-size: 0.8rem; font-family: var(--tt-font-mono); font-weight: 700; color: var(--tt-ink);">
                <?= e($act['old_status']) ?> &rarr; <?= e($act['new_status']) ?>
              </span>
            </td>
            <td style="font-size: 0.85rem; color: var(--tt-ink);"><?= e($act['note'] ?: '-') ?></td>
            <td style="font-size: 0.85rem;"><?= e($act['actor_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
