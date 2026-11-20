<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Verifikasi Kepemilikan</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Daftar Seluruh Pengajuan Klaim</h1>
  </div>
  <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
    <a href="?status=" class="btn <?= empty($selectedStatus) ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Semua</a>
    <a href="?status=pending" class="btn <?= $selectedStatus === 'pending' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Menunggu (Pending)</a>
    <a href="?status=approved" class="btn <?= $selectedStatus === 'approved' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Disetujui</a>
    <a href="?status=rejected" class="btn <?= $selectedStatus === 'rejected' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Ditolak</a>
  </div>
</div>

<div class="card reveal-fade-up" style="padding: 1.5rem;">
  <?php if (!empty($claims)): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Barang Temuan Terkait</th>
            <th>Pemohon Klaim</th>
            <th>Tanggal Klaim</th>
            <th>Status</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($claims as $c): ?>
            <tr>
              <td style="font-family: var(--tt-font-mono); font-weight: 700;">#<?= $c['id'] ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $c['report_id']) ?>" style="text-decoration: none; color: var(--tt-ink);">
                  <strong style="color: var(--tt-forest);">#<?= e($c['reference_code']) ?></strong> - <?= e($c['report_title']) ?>
                </a>
              </td>
              <td>
                <strong style="color: var(--tt-ink);"><?= e($c['claimant_name']) ?></strong>
                <div style="font-size: 0.75rem; color: var(--tt-muted);"><?= e($c['claimant_email']) ?></div>
              </td>
              <td style="white-space: nowrap;"><?= format_datetime($c['created_at']) ?></td>
              <td><?= status_badge($c['status']) ?></td>
              <td style="text-align: right; white-space: nowrap;">
                <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn btn-secondary btn-sm">Verifikasi Detail &rarr;</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 3rem 1.5rem; text-align: center; color: var(--tt-muted); background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px dashed var(--tt-border);">
      Tidak ada klaim kepemilikan yang ditemukan pada status ini.
    </div>
  <?php endif; ?>
</div>
