<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Dashboard Pengendalian</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Pusat Kontrol Administrator</h1>
  <p style="color: var(--color-ink-light); font-size: 0.92rem;">
    Pantau seluruh lalu lintas pelaporan barang hilang, barang temuan, dan verifikasi klaim kepemilikan kampus secara terpusat.
  </p>
</div>

<!-- Operational Statistics -->
<div class="grid-stats" style="margin-bottom: 2rem;">
  <div class="stat-box">
    <div class="stat-num"><?= $stats['total'] ?></div>
    <div class="stat-label">Total Seluruh Laporan</div>
  </div>
  <div class="stat-box accent">
    <div class="stat-num"><?= $stats['pending_claims'] ?></div>
    <div class="stat-label">Klaim Menunggu Verifikasi</div>
  </div>
  <div class="stat-box">
    <div class="stat-num"><?= $stats['returned'] ?></div>
    <div class="stat-label">Barang Selesai Dikembalikan</div>
  </div>
  <div class="stat-box">
    <div class="stat-num"><?= $stats['total_users'] ?></div>
    <div class="stat-label">Pengguna Terdaftar</div>
  </div>
</div>

<!-- Pending Claims Section (Highest Operational Priority) -->
<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <h2 style="font-size: 1.15rem; color: var(--color-ink); display: flex; align-items: center; gap: 0.5rem;">
      <span style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--color-terracotta);"></span>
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
                <strong>#<?= e($pc['reference_code']) ?></strong> - <?= e($pc['report_title']) ?>
              </td>
              <td>
                <strong><?= e($pc['claimant_name']) ?></strong>
                <div style="font-size: 0.75rem; color: var(--color-muted);"><?= e($pc['claimant_email']) ?></div>
              </td>
              <td><?= format_datetime($pc['created_at']) ?></td>
              <td style="max-width: 250px; font-size: 0.82rem; color: var(--color-ink-light);">
                <?= e(mb_strimwidth($pc['claim_message'], 0, 75, '...')) ?>
              </td>
              <td style="text-align: right;">
                <a href="<?= url('/admin/claim-review.php?id=' . $pc['id']) ?>" class="btn btn-primary btn-sm">Verifikasi Bukti &rarr;</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 2rem; text-align: center; color: var(--color-muted); background: var(--color-paper); border-radius: var(--radius-sm);">
      Tidak ada klaim yang sedang menunggu verifikasi saat ini.
    </div>
  <?php endif; ?>
</div>

<!-- Recent System Audit Log -->
<div class="card" style="padding: 1.5rem;">
  <h2 style="font-size: 1.15rem; margin-bottom: 1rem; color: var(--color-ink);">Riwayat Aktivitas & Perubahan Status Terakhir</h2>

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
              <td style="font-family: var(--font-mono); font-size: 0.78rem;"><?= format_datetime($act['created_at']) ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $act['report_id']) ?>">
                  <strong>#<?= e($act['reference_code']) ?></strong> - <?= e($act['report_title']) ?>
                </a>
              </td>
              <td>
                <span style="font-size: 0.8rem; font-family: var(--font-mono);"><?= e($act['old_status']) ?> &rarr; <?= e($act['new_status']) ?></span>
              </td>
              <td style="font-size: 0.82rem; color: var(--color-ink);"><?= e($act['note'] ?: '-') ?></td>
              <td style="font-size: 0.82rem;"><?= e($act['actor_name']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
