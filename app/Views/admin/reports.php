<?php
$reportList = $reports ?? ($results['items'] ?? []);
$totalItems = (int)($pagination['total'] ?? ($results['total'] ?? count($reportList)));
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Manajemen Seluruh Laporan</h1>
    <p class="tt-muted mb-0 small">Moderasi laporan publik maupun tersembunyi, kontrol status operasional, dan pengarsipan barang kampus.</p>
  </div>
  <span class="status-chip chip-published font-mono"><?= $totalItems ?> Total Laporan</span>
</div>

<!-- Admin Filter Bar -->
<section class="filter-panel" aria-label="Filter laporan administrator">
  <form action="<?= url('/admin/reports.php') ?>" method="GET" class="row g-2 align-items-end">
    <div class="col-12 col-md-3">
      <label class="form-label-modern" for="adm-rep-q">Cari Laporan</label>
      <input type="text" id="adm-rep-q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Kata kunci, judul, ref..." class="form-control-modern">
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label-modern" for="adm-rep-type">Jenis</label>
      <select id="adm-rep-type" name="type" class="form-select-modern">
        <option value="">Semua Jenis</option>
        <option value="lost" <?= ($filters['type'] ?? '') === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
        <option value="found" <?= ($filters['type'] ?? '') === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label-modern" for="adm-rep-cat">Kategori</label>
      <select id="adm-rep-cat" name="category" class="form-select-modern">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories ?? [] as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>" <?= (string)($filters['category_id'] ?? '') === (string)$cat['id'] ? 'selected' : '' ?>>
            <?= e($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-6 col-md-3">
      <label class="form-label-modern" for="adm-rep-status">Status Operasional</label>
      <select id="adm-rep-status" name="status" class="form-select-modern">
        <option value="">Semua Status</option>
        <option value="pending_review" <?= ($filters['status'] ?? '') === 'pending_review' ? 'selected' : '' ?>>Ditinjau</option>
        <option value="published" <?= ($filters['status'] ?? '') === 'published' ? 'selected' : '' ?>>Aktif</option>
        <option value="claim_pending" <?= ($filters['status'] ?? '') === 'claim_pending' ? 'selected' : '' ?>>Proses Klaim</option>
        <option value="returned" <?= ($filters['status'] ?? '') === 'returned' ? 'selected' : '' ?>>Sudah Dikembalikan</option>
        <option value="resolved" <?= ($filters['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>Selesai</option>
        <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
        <option value="archived" <?= ($filters['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Arsip</option>
      </select>
    </div>

    <div class="col-6 col-md-2 d-flex gap-2">
      <button type="submit" class="btn-tt btn-tt-primary flex-grow-1">Filter</button>
      <a href="<?= url('/admin/reports.php') ?>" class="btn-tt btn-tt-secondary">Reset</a>
    </div>
  </form>
</section>

<!-- Reports Table -->
<div class="surface-card mb-4">
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Kode Ref</th>
          <th>Nama Barang</th>
          <th>Jenis</th>
          <th>Kategori</th>
          <th>Lokasi</th>
          <th>Tanggal Kejadian</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($reportList)): ?>
          <?php foreach ($reportList as $item): ?>
            <tr>
              <td class="font-mono fw-bold tt-muted tt-col-ref" data-label="Kode Ref">#<?= e($item['reference_code']) ?></td>
              <td data-label="Nama Barang">
                <a
                  href="<?= url('/admin/report-detail.php?id=' . (int)$item['id']) ?>"
                  class="fw-bold font-display item-card-title-link tt-truncate-2"
                  title="<?= e($item['title']) ?>"
                >
                  <?= e($item['title']) ?>
                </a>
              </td>
              <td class="tt-col-nowrap" data-label="Jenis">
                <span class="badge-tag <?= $item['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                  <?= $item['report_type'] === 'lost' ? 'HILANG' : 'TEMUAN' ?>
                </span>
              </td>
              <td class="small tt-muted" data-label="Kategori">
                <span class="tt-truncate-1" title="<?= e($item['category_name']) ?>"><?= e($item['category_name']) ?></span>
              </td>
              <td class="small tt-muted" data-label="Lokasi">
                <span class="tt-truncate-2" title="<?= e($item['location_name']) ?>"><?= e($item['location_name']) ?></span>
              </td>
              <td class="small tt-muted font-mono tt-col-nowrap" data-label="Tanggal"><?= format_date($item['event_date']) ?></td>
              <td class="tt-col-nowrap" data-label="Status"><?= status_badge((string)$item['status']) ?></td>
              <td class="text-end tt-col-action" data-label="Aksi">
                <a href="<?= url('/admin/report-detail.php?id=' . (int)$item['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                  Moderasi &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="p-4">
              <div class="empty-state">
                <h2 class="empty-state-title">Tidak Ada Laporan yang Cocok</h2>
                <p class="empty-state-desc mb-0">Coba ubah filter pencarian atau reset ke semua status.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require dirname(__DIR__) . '/components/pagination.php'; ?>

<?php require dirname(__DIR__) . '/components/pagination.php'; ?>
