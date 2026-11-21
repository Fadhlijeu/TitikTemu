<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1 font-display">Katalog Barang Kampus</h1>
    <p class="text-muted mb-0 small">Daftar arsip pencarian barang hilang dan penemuan barang di lingkungan kampus.</p>
  </div>
  <div>
    <span class="badge bg-white text-dark border px-3 py-2 rounded-pill font-mono" style="font-size: 0.8rem;">
      <?= $results['total'] ?> Laporan Terdaftar
    </span>
  </div>
</div>

<!-- Modern Filters Bar -->
<div class="surface-card p-3 mb-4">
  <form action="<?= url('/browse.php') ?>" method="GET" class="row g-2 align-items-end">
    <div class="col-12 col-md-4">
      <label class="form-label-modern mb-1">Pencarian Kata Kunci</label>
      <div class="position-relative">
        <input type="text" name="q" value="<?= e($filters['q']) ?>" class="form-control-modern pe-4" placeholder="Nama barang, ciri, merek...">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </div>
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label-modern mb-1">Jenis Laporan</label>
      <select name="type" class="form-select-modern">
        <option value="">Semua Jenis</option>
        <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
        <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label-modern mb-1">Kategori</label>
      <select name="category" class="form-select-modern">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?>>
            <?= e($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <label class="form-label-modern mb-1">Lokasi Kampus</label>
      <select name="location" class="form-select-modern">
        <option value="">Semua Lokasi</option>
        <?php foreach ($locations as $loc): ?>
          <option value="<?= $loc['id'] ?>" <?= $filters['location_id'] == $loc['id'] ? 'selected' : '' ?>>
            <?= e($loc['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-6 col-md-2 d-flex gap-2">
      <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center">Filter</button>
      <a href="<?= url('/browse.php') ?>" class="btn-tactile btn-tactile-secondary" title="Reset Filter">Reset</a>
    </div>
  </form>
</div>

<!-- Results Card Grid -->
<?php if (!empty($results['items'])): ?>
  <div class="row g-3 mb-4">
    <?php foreach ($results['items'] as $item): ?>
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <a href="<?= url('/item.php?id=' . $item['id']) ?>" class="item-card">
          <div class="item-card-media">
            <img src="<?= asset($item['primary_image']) ?>" class="item-card-img" alt="<?= e($item['title']) ?>">
            <div class="item-card-badges">
              <span class="badge-tag <?= $item['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                <?= strtoupper($item['report_type']) ?>
              </span>
              <span class="badge bg-dark bg-opacity-75 text-white font-mono" style="font-size: 0.68rem;">
                #<?= e($item['reference_code']) ?>
              </span>
            </div>
          </div>

          <div class="item-card-content">
            <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
              <span class="badge bg-light text-muted border font-mono text-truncate" style="font-size: 0.68rem; max-width: 130px; padding: 0.2rem 0.5rem; letter-spacing: 0.02em;">
                <?= e($item['category_name']) ?>
              </span>
              <span class="status-chip chip-<?= e($item['status']) ?>" style="font-size: 0.68rem; padding: 0.15rem 0.5rem;">
                <?= e(str_replace('_', ' ', $item['status'])) ?>
              </span>
            </div>

            <h3 class="item-card-title"><?= e($item['title']) ?></h3>
            <p class="item-card-desc"><?= e($item['description']) ?></p>

            <div class="item-card-meta">
              <span class="d-flex align-items-center gap-1 text-muted text-truncate me-2" style="font-size: 0.78rem;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span class="text-truncate"><?= e($item['location_name']) ?></span>
              </div>
              <span class="font-mono text-muted text-nowrap" style="font-size: 0.72rem;"><?= format_date($item['event_date']) ?></span>
            </div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="d-flex justify-content-center mt-4">
    <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
  </div>
<?php else: ?>
  <div class="surface-card p-5 text-center text-muted">
    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="text-muted mb-3 opacity-50"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    <h3 class="h5 font-display text-dark mb-1">Tidak Ada Laporan yang Cocok</h3>
    <p class="small text-muted mb-3">Coba gunakan kata kunci umum atau reset filter pencarian Anda.</p>
    <a href="<?= url('/browse.php') ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">Reset Filter Pencarian</a>
  </div>
<?php endif; ?>
