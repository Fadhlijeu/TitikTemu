<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Manajemen Seluruh Laporan</h1>
    <p class="text-secondary mb-0 small">Moderasi, kontrol status operasional, dan arsip data barang kampus.</p>
  </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
  <div class="card-body p-3">
    <form action="<?= url('/admin/reports.php') ?>" method="GET" class="row g-2 align-items-end">
      <div class="col-12 col-md-4">
        <label class="form-label small text-secondary mb-1">Cari Laporan</label>
        <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Kata kunci, judul, merek..." class="form-control form-control-sm">
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label small text-secondary mb-1">Jenis</label>
        <select name="type" class="form-select form-select-sm">
          <option value="">Semua Jenis</option>
          <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
          <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
        </select>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label small text-secondary mb-1">Status Operasional</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>published (Terbit)</option>
          <option value="claim_pending" <?= $filters['status'] === 'claim_pending' ? 'selected' : '' ?>>claim_pending (Klaim Diproses)</option>
          <option value="returned" <?= $filters['status'] === 'returned' ? 'selected' : '' ?>>returned (Dikembalikan)</option>
          <option value="pending_review" <?= $filters['status'] === 'pending_review' ? 'selected' : '' ?>>pending_review (Menunggu Review)</option>
          <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>archived (Diarsipkan)</option>
        </select>
      </div>

      <div class="col-12 col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Terapkan Filter</button>
        <a href="<?= url('/admin/reports.php') ?>" class="btn btn-outline-secondary btn-sm" title="Reset">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card mb-4">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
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
              <td class="font-monospace fw-bold text-secondary">#<?= e($item['reference_code']) ?></td>
              <td>
                <a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" class="fw-semibold text-dark text-decoration-none">
                  <?= e($item['title']) ?>
                </a>
              </td>
              <td>
                <span class="badge <?= $item['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                  <?= strtoupper($item['report_type']) ?>
                </span>
              </td>
              <td class="small text-secondary"><?= e($item['category_name']) ?></td>
              <td class="small text-secondary"><?= e($item['location_name']) ?></td>
              <td class="small text-secondary text-nowrap"><?= format_date($item['event_date']) ?></td>
              <td><?= status_badge($item['status']) ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.78rem;">
                  Moderasi &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-5 text-secondary small">Tidak ada laporan yang sesuai dengan filter.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (!empty($results['items'])): ?>
    <div class="card-footer bg-white border-top py-2">
      <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
    </div>
  <?php endif; ?>
</div>
