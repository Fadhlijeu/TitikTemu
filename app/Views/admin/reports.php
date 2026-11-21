<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Manajemen Seluruh Laporan</h1>
    <p class="text-muted mb-0 small">Moderasi, kontrol status operasional, dan arsip data barang kampus.</p>
  </div>
</div>

<!-- Filters Bar -->
<div class="surface-card p-3 mb-4">
  <form action="<?= url('/admin/reports.php') ?>" method="GET" class="row g-2 align-items-end">
    <div class="col-12 col-md-4">
      <label class="form-label-modern mb-1">Cari Laporan</label>
      <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Kata kunci, judul, merek..." class="form-control-modern form-control-sm">
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label-modern mb-1">Jenis</label>
      <select name="type" class="form-select-modern form-select-sm">
        <option value="">Semua Jenis</option>
        <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
        <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
      </select>
    </div>

    <div class="col-6 col-md-3">
      <label class="form-label-modern mb-1">Status Operasional</label>
      <select name="status" class="form-select-modern form-select-sm">
        <option value="">Semua Status</option>
        <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>published (Terbit)</option>
        <option value="claim_pending" <?= $filters['status'] === 'claim_pending' ? 'selected' : '' ?>>claim_pending (Klaim Diproses)</option>
        <option value="returned" <?= $filters['status'] === 'returned' ? 'selected' : '' ?>>returned (Dikembalikan)</option>
        <option value="pending_review" <?= $filters['status'] === 'pending_review' ? 'selected' : '' ?>>pending_review (Menunggu Review)</option>
        <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>archived (Diarsipkan)</option>
      </select>
    </div>

    <div class="col-12 col-md-3 d-flex gap-2">
      <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center">Terapkan Filter</button>
      <a href="<?= url('/admin/reports.php') ?>" class="btn-tactile btn-tactile-secondary" title="Reset">Reset</a>
    </div>
  </form>
</div>

<!-- Table -->
<div class="surface-card mb-4">
  <div class="table-responsive">
    <table class="table-modern">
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
        <?php if (!empty($results['items'])): ?>
          <?php foreach ($results['items'] as $item): ?>
            <tr>
              <td class="font-mono fw-bold text-muted">#<?= e($item['reference_code']) ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" class="fw-bold font-display text-dark text-decoration-none">
                  <?= e($item['title']) ?>
                </a>
              </td>
              <td>
                <span class="badge-tag <?= $item['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                  <?= strtoupper($item['report_type']) ?>
                </span>
              </td>
              <td class="small text-muted"><?= e($item['category_name']) ?></td>
              <td class="small text-muted"><?= e($item['location_name']) ?></td>
              <td class="small text-muted font-mono text-nowrap"><?= format_date($item['event_date']) ?></td>
              <td>
                <span class="status-chip chip-<?= e($item['status']) ?>">
                  <?= e(str_replace('_', ' ', $item['status'])) ?>
                </span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
                  Moderasi &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-5 text-muted small">Tidak ada laporan yang sesuai dengan filter.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (!empty($results['items'])): ?>
    <div class="p-3 border-top">
      <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
    </div>
  <?php endif; ?>
</div>
