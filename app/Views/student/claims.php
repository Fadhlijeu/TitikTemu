<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Riwayat Pengajuan Klaim</h1>
    <p class="tt-muted mb-0 small">Pantau status verifikasi barang temuan yang Anda klaim kepada petugas kampus.</p>
  </div>
  <a href="<?= url('/browse.php?type=found') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
    Cari Barang Temuan Lainnya &rarr;
  </a>
</div>

<div class="surface-card mb-4">
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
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
              <td data-label="Barang">
                <div class="fw-bold font-display">
                  <a href="<?= url('/item.php?id=' . (int)$cl['report_id']) ?>" class="item-card-title-link">
                    <?= e($cl['report_title']) ?>
                  </a>
                </div>
                <span class="item-card-ref">#<?= e($cl['reference_code']) ?></span>
              </td>
              <td class="text-nowrap small tt-muted font-mono" data-label="Waktu"><?= format_datetime($cl['created_at']) ?></td>
              <td class="small tt-muted tt-prose" data-label="Penjelasan">
                <?= e(mb_strimwidth((string)$cl['claim_message'], 0, 90, '...')) ?>
              </td>
              <td data-label="Status">
                <?= status_badge((string)$cl['status']) ?>
              </td>
              <td class="small" data-label="Catatan Admin">
                <?= e($cl['review_note'] ?: 'Menunggu pemeriksaan petugas...') ?>
              </td>
              <td class="text-end text-nowrap" data-label="Aksi">
                <div class="d-inline-flex gap-1">
                  <a href="<?= url('/item.php?id=' . (int)$cl['report_id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                    Lihat Barang
                  </a>
                  <?php if (($cl['status'] ?? '') === 'pending'): ?>
                    <form
                      action="<?= url('/claim-cancel.php') ?>"
                      method="POST"
                      class="d-inline"
                      data-confirm="Batalkan pengajuan klaim untuk barang &quot;<?= e($cl['report_title']) ?>&quot;?"
                      data-confirm-title="Batalkan Pengajuan Klaim"
                      data-confirm-ok="Ya, Batalkan"
                      data-confirm-variant="danger"
                    >
                      <?= csrf_field() ?>
                      <input type="hidden" name="claim_id" value="<?= (int)$cl['id'] ?>">
                      <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Batalkan</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="p-4">
              <div class="empty-state">
                <h2 class="empty-state-title">Belum Ada Pengajuan Klaim</h2>
                <p class="empty-state-desc">Anda belum pernah mengajukan klaim kepemilikan barang temuan.</p>
                <a href="<?= url('/browse.php?type=found') ?>" class="btn-tt btn-tt-primary btn-tt-sm">Lihat Katalog Barang Temuan</a>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
