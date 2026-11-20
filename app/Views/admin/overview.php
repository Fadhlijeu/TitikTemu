<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Dashboard Pengendalian</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Pusat Kontrol Administrator</h1>
    <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.4rem;">
      Pantau seluruh lalu lintas pelaporan barang hilang, barang temuan, dan verifikasi klaim kepemilikan kampus secara terpusat.
    </p>
  </div>
</div>

<!-- Operational Statistics -->
<div class="grid-stats reveal-fade-up" style="margin-bottom: 2rem;">
  <div class="stat-box">
    <div class="stat-num"><?= $stats['total'] ?></div>
    <div class="stat-label">Total Seluruh Laporan</div>
  </div>
  <div class="stat-box accent">
    <div class="stat-num" style="color: var(--tt-coral);"><?= $stats['pending_claims'] ?></div>
    <div class="stat-label">Klaim Menunggu Verifikasi</div>
  </div>
  <div class="stat-box">
    <div class="stat-num" style="color: var(--tt-forest);"><?= $stats['returned'] ?></div>
    <div class="stat-label">Barang Selesai Dikembalikan</div>
  </div>
  <div class="stat-box">
    <div class="stat-num"><?= $stats['total_users'] ?></div>
    <div class="stat-label">Pengguna Terdaftar</div>
  </div>
</div>

<!-- Pending Claims Section (Highest Operational Priority) -->
<div class="card reveal-fade-up" style="padding: 1.5rem; margin-bottom: 2rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
    <h2 style="font-size: 1.18rem; color: var(--tt-ink); display: flex; align-items: center; gap: 0.6rem;">
      <span style="width: 10px; height: 10px; border-radius: 50%; background-color: var(--tt-coral); display: inline-block;"></span>
      Pengajuan Klaim yang Perlu Diverifikasi Segera
    </h2>
    <a href="<?= url('/admin/claims.php?status=pending') ?>" class="btn btn-secondary btn-sm">Lihat Semua Klaim &rarr;</a>
  </div>

  <?php if (!empty($pendingClaimsList)): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Barang Temuan</th>
            <th>Pemohon Klaim</th>
            <th>Tanggal Pengajuan</th>
            <th>Penjelasan Klaim Singkat</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pendingClaimsList as $pc): ?>
            <tr>
              <td>
                <strong style="color: var(--tt-forest);">#<?= e($pc['reference_code']) ?></strong> - <span style="font-weight: 600; color: var(--tt-ink);"><?= e($pc['report_title']) ?></span>
              </td>
              <td>
                <strong style="color: var(--tt-ink);"><?= e($pc['claimant_name']) ?></strong>
                <div style="font-size: 0.75rem; color: var(--tt-muted);"><?= e($pc['claimant_email']) ?></div>
              </td>
              <td style="white-space: nowrap;"><?= format_datetime($pc['created_at']) ?></td>
              <td style="max-width: 260px; font-size: 0.84rem; color: var(--tt-ink-light);">
                <?= e(mb_strimwidth($pc['claim_message'], 0, 75, '...')) ?>
              </td>
              <td style="text-align: right; white-space: nowrap;">
                <a href="<?= url('/admin/claim-review.php?id=' . $pc['id']) ?>" class="btn btn-primary btn-sm">Verifikasi Bukti &rarr;</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 2.5rem 1rem; text-align: center; color: var(--tt-muted); background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px dashed var(--tt-border);">
      Tidak ada klaim yang sedang menunggu verifikasi saat ini. Seluruh berkas tertata rapi.
    </div>
  <?php endif; ?>
</div>

<!-- Recent System Audit Log -->
<div class="card reveal-fade-up" style="padding: 1.5rem;">
  <h2 style="font-size: 1.18rem; margin-bottom: 1.25rem; color: var(--tt-ink);">Riwayat Aktivitas & Perubahan Status Terakhir</h2>

  <?php if (!empty($recentActivities)): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Waktu</th>
            <th>Laporan</th>
            <th>Perubahan Status</th>
            <th>Catatan</th>
            <th>Aktor</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentActivities as $act): ?>
            <tr>
              <td style="font-family: var(--tt-font-mono); font-size: 0.78rem; white-space: nowrap;"><?= format_datetime($act['created_at']) ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>" style="text-decoration: none; color: var(--tt-ink);">
                  <strong style="color: var(--tt-forest);">#<?= e($act['reference_code']) ?></strong> - <?= e($act['report_title']) ?>
                </a>
              </td>
              <td>
                <span style="font-size: 0.8rem; font-family: var(--tt-font-mono); font-weight: 600;"><?= e($act['old_status']) ?> &rarr; <?= e($act['new_status']) ?></span>
              </td>
              <td style="font-size: 0.84rem; color: var(--tt-ink);"><?= e($act['note'] ?: '-') ?></td>
              <td style="font-size: 0.84rem;"><?= e($act['actor_name']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
