<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Status Rekonsiliasi</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Riwayat Pengajuan Klaim Saya</h1>
    <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.4rem;">
      Pantau verifikasi bukti kepemilikan oleh Administrator untuk barang temuan yang Anda klaim.
    </p>
  </div>
</div>

<div class="card reveal-fade-up" style="padding: 1.5rem;">
  <?php if (!empty($claims)): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Barang Temuan Terkait</th>
            <th>Tanggal Klaim</th>
            <th>Pesan Klaim</th>
            <th>Status Verifikasi</th>
            <th>Catatan Administrator</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($claims as $cl): ?>
            <tr>
              <td>
                <strong><a href="<?= url('/item.php?id=' . $cl['report_id']) ?>" style="color: var(--tt-ink); text-decoration: none;"><?= e($cl['report_title']) ?></a></strong>
                <div style="font-family: var(--tt-font-mono); font-size: 0.75rem; color: var(--tt-muted);">#<?= e($cl['reference_code']) ?></div>
              </td>
              <td style="white-space: nowrap;"><?= format_datetime($cl['created_at']) ?></td>
              <td style="max-width: 280px; font-size: 0.84rem; color: var(--tt-ink-light);">
                <?= e(mb_strimwidth($cl['claim_message'], 0, 90, '...')) ?>
              </td>
              <td><?= status_badge($cl['status']) ?></td>
              <td style="font-size: 0.84rem; color: var(--tt-ink);">
                <?= e($cl['review_note'] ?: 'Sedang ditinjau oleh administrator...') ?>
              </td>
              <td style="text-align: right; white-space: nowrap;">
                <a href="<?= url('/item.php?id=' . $cl['report_id']) ?>" class="btn btn-secondary btn-sm">Lihat Barang</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 3rem 1.5rem; text-align: center; color: var(--tt-muted); background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px dashed var(--tt-border);">
      <p style="font-size: 0.95rem; margin-bottom: 0.5rem;">Anda belum pernah mengajukan klaim kepemilikan barang temuan.</p>
      <a href="<?= url('/browse.php?type=found') ?>" class="btn btn-primary btn-sm" style="margin-top: 0.75rem;">Cari di Katalog Barang Temuan &rarr;</a>
    </div>
  <?php endif; ?>
</div>
