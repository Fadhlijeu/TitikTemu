<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Status Rekonsiliasi</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Riwayat Pengajuan Klaim Saya</h1>
  <p style="color: var(--color-ink-light); font-size: 0.92rem;">
    Pantau verifikasi bukti kepemilikan oleh Administrator untuk barang temuan yang Anda klaim.
  </p>
</div>

<div class="card" style="padding: 1.5rem;">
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
                <strong><a href="<?= url('/item.php?id=' . $cl['report_id']) ?>"><?= e($cl['report_title']) ?></a></strong>
                <div style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--color-muted);">#<?= e($cl['reference_code']) ?></div>
              </td>
              <td><?= format_datetime($cl['created_at']) ?></td>
              <td style="max-width: 280px; font-size: 0.82rem; color: var(--color-ink-light);">
                <?= e(mb_strimwidth($cl['claim_message'], 0, 90, '...')) ?>
              </td>
              <td><?= status_badge($cl['status']) ?></td>
              <td style="font-size: 0.82rem; color: var(--color-ink);">
                <?= e($cl['review_note'] ?: 'Sedang ditinjau oleh administrator...') ?>
              </td>
              <td style="text-align: right;">
                <a href="<?= url('/item.php?id=' . $cl['report_id']) ?>" class="btn btn-secondary btn-sm">Lihat Barang</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 3rem; text-align: center; color: var(--color-muted);">
      <p>Anda belum pernah mengajukan klaim kepemilikan barang temuan.</p>
      <a href="<?= url('/browse.php?type=found') ?>" class="btn btn-primary btn-sm" style="margin-top: 1rem;">Cari di Katalog Barang Temuan &rarr;</a>
    </div>
  <?php endif; ?>
</div>
