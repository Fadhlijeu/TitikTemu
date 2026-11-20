<?php
$lostCount = count($lostReports);
$foundCount = count($foundReports);
$pendingClaimsCount = count(array_filter($claims, fn($c) => $c['status'] === 'pending'));
$resolvedCount = count(array_filter(array_merge($lostReports, $foundReports), fn($r) => in_array($r['status'], ['returned', 'resolved'])));
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">My Dashboard</h1>
    <p class="text-secondary mb-0 small">Kelola laporan barang hilang, temuan, dan pemantauan verifikasi klaim Anda.</p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-warning text-dark fw-semibold btn-sm">
      + Lapor Barang Hilang
    </a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-success text-white fw-semibold btn-sm">
      + Lapor Barang Temuan
    </a>
  </div>
</div>

<!-- Widgets Summary -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #d99a32;">
      <div class="widget-stat-number" style="color: #b06000;"><?= $lostCount ?></div>
      <div class="widget-stat-label">Laporan Hilang</div>
      <svg class="widget-stat-icon text-warning" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #285b49;">
      <div class="widget-stat-number" style="color: #285b49;"><?= $foundCount ?></div>
      <div class="widget-stat-label">Laporan Temuan</div>
      <svg class="widget-stat-icon text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #4789c8;">
      <div class="widget-stat-number" style="color: #1a73e8;"><?= $pendingClaimsCount ?></div>
      <div class="widget-stat-label">Klaim Menunggu</div>
      <svg class="widget-stat-icon text-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="widget-stat" style="border-left: 4px solid #23865a;">
      <div class="widget-stat-number" style="color: #23865a;"><?= $resolvedCount ?></div>
      <div class="widget-stat-label">Laporan Selesai</div>
      <svg class="widget-stat-icon text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
  </div>
</div>

<!-- Lost Reports Table -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Barang Hilang yang Saya Laporkan</span>
    <span class="badge bg-secondary"><?= $lostCount ?> Laporan</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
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
              <td class="font-monospace fw-bold text-secondary">#<?= e($rep['reference_code']) ?></td>
              <td>
                <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="text-decoration-none fw-semibold text-dark">
                  <?= e($rep['title']) ?>
                </a>
              </td>
              <td><?= e($rep['location_name']) ?></td>
              <td class="text-nowrap small text-secondary"><?= format_date($rep['event_date']) ?></td>
              <td><?= status_badge($rep['status']) ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/report-edit.php?id=' . $rep['id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">Edit</a>
                <form action="<?= url('/report-delete.php') ?>" method="POST" onsubmit="return confirm('Hapus laporan ini?');" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= $rep['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 0.78rem;">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-secondary small">Anda belum membuat laporan kehilangan barang.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Found Reports Table -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Barang Temuan yang Saya Laporkan</span>
    <span class="badge bg-secondary"><?= $foundCount ?> Laporan</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Kode Ref</th>
          <th>Nama Barang</th>
          <th>Lokasi Ditemukan</th>
          <th>Tanggal Temuan</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($foundReports)): ?>
          <?php foreach ($foundReports as $rep): ?>
            <tr>
              <td class="font-monospace fw-bold text-secondary">#<?= e($rep['reference_code']) ?></td>
              <td>
                <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="text-decoration-none fw-semibold text-dark">
                  <?= e($rep['title']) ?>
                </a>
              </td>
              <td><?= e($rep['location_name']) ?></td>
              <td class="text-nowrap small text-secondary"><?= format_date($rep['event_date']) ?></td>
              <td><?= status_badge($rep['status']) ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/report-edit.php?id=' . $rep['id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">Edit</a>
                <form action="<?= url('/report-delete.php') ?>" method="POST" onsubmit="return confirm('Hapus laporan temuan ini?');" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= $rep['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 0.78rem;">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 text-secondary small">Anda belum membuat laporan barang temuan.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
