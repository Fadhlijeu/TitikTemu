<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Browse Items</h1>
    <p class="text-secondary mb-0 small">Katalog inventaris pencarian barang hilang dan temuan kampus.</p>
  </div>
  <div>
    <span class="badge bg-secondary" style="font-size: 0.85rem;">
      <?= $results['total'] ?> Laporan Ditemukan
    </span>
  </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
  <div class="card-body p-3">
    <form action="<?= url('/browse.php') ?>" method="GET" class="row g-2 align-items-end">
      <div class="col-12 col-md-4">
        <label class="form-label small text-secondary mb-1">Kata Kunci</label>
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-light border-end-0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </span>
          <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control form-control-sm border-start-0 ps-0" placeholder="Cari nama, merek, ciri...">
        </div>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label small text-secondary mb-1">Jenis Laporan</label>
        <select name="type" class="form-select form-select-sm">
          <option value="">Semua Jenis</option>
          <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
          <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label small text-secondary mb-1">Kategori</label>
        <select name="category" class="form-select form-select-sm">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?>>
              <?= e($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label small text-secondary mb-1">Lokasi</label>
        <select name="location" class="form-select form-select-sm">
          <option value="">Semua Lokasi</option>
          <?php foreach ($locations as $loc): ?>
            <option value="<?= $loc['id'] ?>" <?= $filters['location_id'] == $loc['id'] ? 'selected' : '' ?>>
              <?= e($loc['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2 d-flex gap-1">
        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Filter</button>
        <a href="<?= url('/browse.php') ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filter">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Results Grid -->
<?php if (!empty($results['items'])): ?>
  <div class="row g-3 mb-4">
    <?php foreach ($results['items'] as $item): ?>
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100 shadow-sm border">
          <div class="position-relative">
            <img src="<?= asset($item['primary_image']) ?>" class="card-img-top" alt="<?= e($item['title']) ?>" style="height: 160px; object-fit: cover;">
            <span class="position-absolute top-0 start-0 m-2 badge <?= $item['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
              <?= strtoupper($item['report_type']) ?>
            </span>
            <span class="position-absolute top-0 end-0 m-2 font-monospace badge bg-dark bg-opacity-75 small">
              #<?= e($item['reference_code']) ?>
            </span>
          </div>

          <div class="card-body p-3 d-flex flex-column">
            <h6 class="card-title fw-bold mb-1" style="font-size: 0.95rem; line-height: 1.3;">
              <a href="<?= url('/item.php?id=' . $item['id']) ?>" class="text-decoration-none text-dark">
                <?= e($item['title']) ?>
              </a>
            </h6>
            <div class="text-secondary small mb-2 d-flex align-items-center gap-1">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              <span><?= e($item['location_name']) ?></span>
            </div>

            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
              <span class="text-secondary"><?= format_date($item['event_date']) ?></span>
              <a href="<?= url('/item.php?id=' . $item['id']) ?>" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.78rem;">
                Lihat Detail &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <?php require dirname(__DIR__) . '/components/pagination.php'; ?>

<?php else: ?>
  <div class="card text-center p-5">
    <div class="card-body">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-secondary mb-3"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      <h5 class="fw-bold text-dark">Tidak Ada Barang yang Ditemukan</h5>
      <p class="text-secondary small mb-3">Coba ubah kata kunci pencarian atau sesuaikan opsi filter Anda.</p>
      <a href="<?= url('/browse.php') ?>" class="btn btn-sm btn-outline-primary">Lihat Seluruh Katalog</a>
    </div>
  </div>
<?php endif; ?>
