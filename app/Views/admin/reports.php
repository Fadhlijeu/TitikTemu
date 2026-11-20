<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Arsip Master</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Kelola Seluruh Laporan Kampus</h1>
  </div>
</div>

<!-- Filters Bar -->
<div class="card reveal-fade-up" style="padding: 1.25rem; margin-bottom: 1.5rem;">
  <form action="<?= url('/admin/reports.php') ?>" method="GET" class="admin-filter-bar">
    <div style="flex: 1; min-width: 220px;">
      <label class="form-label" for="filter-q">Cari Laporan</label>
      <input type="text" id="filter-q" name="q" value="<?= e($filters['q']) ?>" placeholder="Kata kunci, judul, merek..." class="form-control">
    </div>

    <div style="min-width: 160px;">
      <label class="form-label" for="filter-type">Jenis</label>
      <select id="filter-type" name="type" class="form-control">
        <option value="">Semua Jenis</option>
        <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
        <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
      </select>
    </div>

    <div style="min-width: 180px;">
      <label class="form-label" for="filter-status">Status</label>
      <select id="filter-status" name="status" class="form-control">
        <option value="">Semua Status</option>
        <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Terbit (Published)</option>
        <option value="claim_pending" <?= $filters['status'] === 'claim_pending' ? 'selected' : '' ?>>Klaim Diproses</option>
        <option value="returned" <?= $filters['status'] === 'returned' ? 'selected' : '' ?>>Dikembalikan</option>
        <option value="pending_review" <?= $filters['status'] === 'pending_review' ? 'selected' : '' ?>>Menunggu Review</option>
        <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
      </select>
    </div>

    <div style="display: flex; gap: 0.5rem; align-items: flex-end;">
      <button type="submit" class="btn btn-primary" style="height: 42px;">Filter</button>
      <a href="<?= url('/admin/reports.php') ?>" class="btn btn-secondary" style="height: 42px;">Reset</a>
    </div>
  </form>
</div>

<!-- Table Container -->
<div class="card reveal-fade-up" style="padding: 1.5rem;">
  <?php if (!empty($results['items'])): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode Referensi</th>
            <th>Nama Barang</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Tanggal Kejadian</th>
            <th>Status</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($results['items'] as $item): ?>
            <tr>
              <td style="font-family: var(--tt-font-mono); font-weight: 700;">#<?= e($item['reference_code']) ?></td>
              <td><strong><a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" style="color: var(--tt-ink); text-decoration: none;"><?= e($item['title']) ?></a></strong></td>
              <td>
                <span class="badge-type-<?= $item['report_type'] ?>"><?= strtoupper($item['report_type']) ?></span>
              </td>
              <td><?= e($item['category_name']) ?></td>
              <td><?= e($item['location_name']) ?></td>
              <td><?= format_date($item['event_date']) ?></td>
              <td><?= status_badge($item['status']) ?></td>
              <td style="text-align: right; white-space: nowrap;">
                <a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" class="btn btn-secondary btn-sm">Moderasi &rarr;</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
  <?php else: ?>
    <div style="padding: 3rem 1.5rem; text-align: center; color: var(--tt-muted); background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px dashed var(--tt-border);">
      Tidak ada laporan yang sesuai dengan kriteria filter saat ini.
    </div>
  <?php endif; ?>
</div>
