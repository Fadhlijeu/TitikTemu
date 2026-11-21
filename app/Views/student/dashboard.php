<?php
$lostCount = count($lostReports);
$foundCount = count($foundReports);
$pendingClaimsCount = count(array_filter($claims, fn($c) => $c['status'] === 'pending'));
$resolvedCount = count(array_filter(array_merge($lostReports, $foundReports), fn($r) => in_array($r['status'], ['returned', 'resolved'])));
$userName = \App\Core\Auth::user()['full_name'] ?? 'Mahasiswa';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Dashboard Mahasiswa</h1>
    <p class="text-muted mb-0 small">Selamat datang, <strong><?= e($userName) ?></strong>. Kelola laporan dan pantau status klaim barang Anda.</p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tactile btn-tactile-lost">
      + Lapor Barang Hilang
    </a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tactile btn-tactile-primary">
      + Lapor Barang Temuan
    </a>
  </div>
</div>

<!-- Bento Summary Widgets (No side-stripes) -->
<div class="bento-grid">
  <div class="bento-card bento-lost">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-lost-text);">Laporan Hilang</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-lost-accent);"><?= $lostCount ?></div>
    <div class="bento-card-sub font-mono text-muted">Laporan aktif diajukan</div>
  </div>

  <div class="bento-card bento-found">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-found-text);">Laporan Temuan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-found-accent);"><?= $foundCount ?></div>
    <div class="bento-card-sub font-mono text-muted">Barang yang Anda temukan</div>
  </div>

  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Klaim Berjalan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
      </div>
    </div>
    <div class="bento-card-number text-primary"><?= $pendingClaimsCount ?></div>
    <div class="bento-card-sub font-mono text-muted">Menunggu verifikasi admin</div>
  </div>

  <div class="bento-card bento-returned">
    <div class="bento-card-header">
      <span class="bento-card-label" style="color: var(--tt-forest);">Laporan Selesai</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number" style="color: var(--tt-forest);"><?= $resolvedCount ?></div>
    <div class="bento-card-sub font-mono text-muted">Sudah tuntas / kembali</div>
  </div>
</div>

<!-- Lost Reports Table -->
<div class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <span class="badge-tag badge-lost">LOST</span>
      Barang Hilang yang Saya Laporkan
    </h2>
    <span class="badge bg-light text-muted border font-mono" style="font-size: 0.72rem;"><?= $lostCount ?> Laporan</span>
  </div>
  <div class="table-responsive">
    <table class="table-modern">
      <thead>
        <tr>
          <th>Kode Ref</th>
          <th>Nama Barang</th>
          <th>Lokasi Terakhir</th>
          <th>Tanggal Kejadian</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($lostReports)): ?>
          <?php foreach ($lostReports as $rep): ?>
            <tr>
              <td class="font-mono fw-bold text-muted">#<?= e($rep['reference_code']) ?></td>
              <td>
                <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="fw-bold text-dark font-display text-decoration-none">
                  <?= e($rep['title']) ?>
                </a>
              </td>
              <td class="small text-muted"><?= e($rep['location_name']) ?></td>
              <td class="small text-muted font-mono text-nowrap"><?= format_date($rep['event_date']) ?></td>
              <td>
                <span class="status-chip chip-<?= e($rep['status']) ?>">
                  <?= e(str_replace('_', ' ', $rep['status'])) ?>
                </span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/report-edit.php?id=' . $rep['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">Edit</a>
                <form action="<?= url('/report-delete.php') ?>" method="POST" onsubmit="return confirm('Hapus laporan ini?');" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= $rep['id'] ?>">
                  <button type="submit" class="btn-tactile btn-tactile-sm" style="color: #c5221f; border-color: #fce8e6; background: #fff5f5;">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-muted small">Anda belum membuat laporan kehilangan barang.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Found Reports Table -->
<div class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <span class="badge-tag badge-found">FOUND</span>
      Barang Temuan yang Saya Laporkan
    </h2>
    <span class="badge bg-light text-muted border font-mono" style="font-size: 0.72rem;"><?= $foundCount ?> Laporan</span>
  </div>
  <div class="table-responsive">
    <table class="table-modern">
      <thead>
        <tr>
          <th>Kode Ref</th>
          <th>Nama Barang</th>
          <th>Lokasi Ditemukan</th>
          <th>Tanggal Kejadian</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($foundReports)): ?>
          <?php foreach ($foundReports as $rep): ?>
            <tr>
              <td class="font-mono fw-bold text-muted">#<?= e($rep['reference_code']) ?></td>
              <td>
                <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="fw-bold text-dark font-display text-decoration-none">
                  <?= e($rep['title']) ?>
                </a>
              </td>
              <td class="small text-muted"><?= e($rep['location_name']) ?></td>
              <td class="small text-muted font-mono text-nowrap"><?= format_date($rep['event_date']) ?></td>
              <td>
                <span class="status-chip chip-<?= e($rep['status']) ?>">
                  <?= e(str_replace('_', ' ', $rep['status'])) ?>
                </span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/report-edit.php?id=' . $rep['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">Edit</a>
                <form action="<?= url('/report-delete.php') ?>" method="POST" onsubmit="return confirm('Hapus laporan ini?');" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= $rep['id'] ?>">
                  <button type="submit" class="btn-tactile btn-tactile-sm" style="color: #c5221f; border-color: #fce8e6; background: #fff5f5;">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-muted small">Anda belum membuat laporan penemuan barang.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
