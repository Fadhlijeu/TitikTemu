<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Arsip Master</span>
    <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Kelola Seluruh Laporan Kampus</h1>
  </div>
</div>

<!-- Filters -->
<div class="card" style="padding: 1.25rem; margin-bottom: 1.5rem;">
  <form action="<?= url('/admin/reports.php') ?>" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
    <div style="flex: 1; min-width: 200px;">
      <label class="form-label">Cari Laporan</label>
      <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Kata kunci, judul, merek..." class="form-control">
    </div>

    <div style="min-width: 150px;">
      <label class="form-label">Jenis</label>
      <select name="type" class="form-control">
        <option value="">Semua Jenis</option>
        <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
        <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
      </select>
    </div>

    <div style="min-width: 160px;">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <option value="">Semua Status</option>
        <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Terbit (Published)</option>
        <option value="claim_pending" <?= $filters['status'] === 'claim_pending' ? 'selected' : '' ?>>Klaim Diproses</option>
        <option value="returned" <?= $filters['status'] === 'returned' ? 'selected' : '' ?>>Dikembalikan</option>
        <option value="pending_review" <?= $filters['status'] === 'pending_review' ? 'selected' : '' ?>>Menunggu Review</option>
        <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary btn-sm" style="height: 38px;">Filter</button>
    <a href="<?= url('/admin/reports.php') ?>" class="btn btn-secondary btn-sm" style="height: 38px;">Reset</a>
  </form>
</div>

<!-- Table -->
<div class="card" style="padding: 1.5rem;">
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
              <td style="font-family: var(--font-mono); font-weight: 700;">#<?= e($item['reference_code']) ?></td>
              <td><strong><a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>"><?= e($item['title']) ?></a></strong></td>
              <td>
                <span class="badge-type-<?= $item['report_type'] ?>"><?= strtoupper($item['report_type']) ?></span>
              </td>
              <td><?= e($item['category_name']) ?></td>
              <td><?= e($item['location_name']) ?></td>
              <td><?= format_date($item['event_date']) ?></td>
              <td><?= status_badge($item['status']) ?></td>
              <td style="text-align: right;">
                <a href="<?= url('/admin/report-detail.php?id=' . $item['id']) ?>" class="btn btn-secondary btn-sm">Moderasi &rarr;</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
  <?php else: ?>
    <div style="padding: 3rem; text-align: center; color: var(--color-muted);">
      Tidak ada laporan yang sesuai dengan filter.
    </div>
  <?php endif; ?>
</div>
