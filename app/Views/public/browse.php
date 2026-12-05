<?php
$reportList = $reports ?? ($results['items'] ?? []);
$totalCount = (int)($pagination['total'] ?? ($results['total'] ?? count($reportList)));

$activeChipLabels = [];
if (!empty($filters['q'])) {
    $activeChipLabels['q'] = 'Kata kunci: ' . $filters['q'];
}
if (!empty($filters['type'])) {
    $activeChipLabels['type'] = 'Jenis: ' . ($filters['type'] === 'lost' ? 'Barang Hilang' : 'Barang Temuan');
}
if (!empty($filters['category_id'])) {
    foreach ($categories as $cat) {
        if ((int)$cat['id'] === (int)$filters['category_id']) {
            $activeChipLabels['category'] = 'Kategori: ' . $cat['name'];
            break;
        }
    }
}
if (!empty($filters['location_id'])) {
    foreach ($locations as $loc) {
        if ((int)$loc['id'] === (int)$filters['location_id']) {
            $activeChipLabels['location'] = 'Lokasi: ' . $loc['name'];
            break;
        }
    }
}
if (!empty($filters['building'])) {
    $activeChipLabels['building'] = 'Gedung: ' . $filters['building'];
}
if (!empty($filters['color'])) {
    $activeChipLabels['color'] = 'Warna: ' . $filters['color'];
}
if (!empty($filters['status'])) {
    $activeChipLabels['status'] = 'Status: ' . status_label((string)$filters['status']);
}
if (!empty($filters['date_from'])) {
    $activeChipLabels['date_from'] = 'Dari: ' . $filters['date_from'];
}
if (!empty($filters['date_to'])) {
    $activeChipLabels['date_to'] = 'Sampai: ' . $filters['date_to'];
}
?>

<section class="catalog-hero-banner" aria-label="Tajuk Katalog Barang Kampus" data-reveal="up">
  <div class="catalog-hero-media" aria-hidden="true">
    <?= picture_asset('images/collage/campus-horizon.png', '', 'catalog-hero-horizon', ['aria-hidden' => 'true', 'decoding' => 'async']) ?>
    <?= picture_asset('images/cutouts/headphones.png', '', 'catalog-hero-cutout catalog-hero-cutout--a', ['aria-hidden' => 'true', 'decoding' => 'async']) ?>
    <?= picture_asset('images/cutouts/sunglasses.png', '', 'catalog-hero-cutout catalog-hero-cutout--b', ['aria-hidden' => 'true', 'decoding' => 'async']) ?>
  </div>

  <div class="catalog-hero-content">
    <span class="evidence-desk-stamp mb-2 d-inline-block">Arsip Katalog Mahasiswa</span>
    <h1 class="catalog-hero-title font-display">Katalog Barang Kampus</h1>
    <p class="catalog-hero-sub">Telusuri seluruh laporan kehilangan dan penemuan barang antar mahasiswa di lingkungan kampus.</p>
  </div>

  <div class="catalog-hero-actions">
    <span class="status-chip chip-published font-mono">
      <?= $totalCount ?> Laporan Terdaftar
    </span>
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-lost btn-tt-sm">+ Lapor Hilang</a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tt btn-tt-sun btn-tt-sm">+ Lapor Temuan</a>
  </div>
</section>

<?php
$advFilterCount = 0;
foreach (['category_id', 'location_id', 'building', 'color', 'status', 'date_from'] as $advKey) {
    if (!empty($filters[$advKey])) {
        $advFilterCount++;
    }
}
if (!empty($filters['sort']) && $filters['sort'] !== 'latest') {
    $advFilterCount++;
}
$showAdvancedFilters = $advFilterCount > 0;
?>
<section class="filter-panel" aria-label="Filter pencarian katalog">
  <div class="filter-console-head">
    <div class="quick-cat-strip" role="navigation" aria-label="Pintasan kategori cepat">
      <a href="<?= url('/browse.php') ?>" class="quick-cat-pill <?= empty($filters['category_id']) ? 'active' : '' ?>">Semua Kategori</a>
      <?php foreach ($categories as $cat): ?>
        <?php $isCatActive = (string)($filters['category_id'] ?? '') === (string)$cat['id']; ?>
        <a
          href="<?= url('/browse.php?category=' . (int)$cat['id']) ?>"
          class="quick-cat-pill <?= $isCatActive ? 'active' : '' ?>"
        ><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <form action="<?= url('/browse.php') ?>" method="GET">
    <div class="filter-primary-row">
      <div class="filter-primary-search">
        <label class="visually-hidden" for="browse-q">Kata Kunci Barang / Referensi</label>
        <input type="text" id="browse-q" name="q" value="<?= e($filters['q'] ?? '') ?>" class="form-control-modern" placeholder="Cari barang, warna, atau kode #TT-2026...">
      </div>

      <div class="filter-primary-type">
        <label class="visually-hidden" for="browse-type">Jenis Laporan</label>
        <select id="browse-type" name="type" class="form-select-modern">
          <option value="">Semua Jenis</option>
          <option value="lost" <?= ($filters['type'] ?? '') === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
          <option value="found" <?= ($filters['type'] ?? '') === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
        </select>
      </div>

      <div class="filter-primary-actions">
        <button
          type="button"
          class="btn-tt btn-tt-secondary filter-adv-toggle"
          data-filter-drawer-toggle
          aria-controls="browse-advanced-filters"
          aria-expanded="<?= $showAdvancedFilters ? 'true' : 'false' ?>"
        >
          Filter<?= $advFilterCount > 0 ? ' (' . $advFilterCount . ')' : ' Lanjutan' ?>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
        </button>
        <button type="submit" class="btn-tt btn-tt-primary">Cari</button>
      </div>
    </div>

    <div id="browse-advanced-filters" class="filter-advanced-drawer" <?= $showAdvancedFilters ? '' : 'hidden' ?>>
      <div class="row g-2 g-md-3 align-items-end pt-3 mt-3 border-top">
        <div class="col-6 col-md-3">
          <label class="form-label-modern" for="browse-cat">Kategori</label>
          <select id="browse-cat" name="category" class="form-select-modern">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int)$cat['id'] ?>" <?= (string)($filters['category_id'] ?? '') === (string)$cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-6 col-md-3">
          <label class="form-label-modern" for="browse-loc">Lokasi Spesifik</label>
          <select id="browse-loc" name="location" class="form-select-modern">
            <option value="">Semua Lokasi</option>
            <?php foreach ($locations as $loc): ?>
              <option value="<?= (int)$loc['id'] ?>" <?= (string)($filters['location_id'] ?? '') === (string)$loc['id'] ? 'selected' : '' ?>>
                <?= e($loc['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-6 col-md-2">
          <label class="form-label-modern" for="browse-building">Gedung / Area</label>
          <select id="browse-building" name="building" class="form-select-modern">
            <option value="">Semua Gedung</option>
            <?php foreach ($buildings ?? [] as $bld): ?>
              <option value="<?= e($bld) ?>" <?= ($filters['building'] ?? '') === $bld ? 'selected' : '' ?>>
                <?= e($bld) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-6 col-md-2">
          <label class="form-label-modern" for="browse-color">Warna Dominan</label>
          <input type="text" id="browse-color" name="color" value="<?= e($filters['color'] ?? '') ?>" class="form-control-modern" placeholder="Hitam, Putih...">
        </div>

        <div class="col-6 col-md-2">
          <label class="form-label-modern" for="browse-status">Status</label>
          <select id="browse-status" name="status" class="form-select-modern">
            <option value="">Semua Status</option>
            <option value="published" <?= ($filters['status'] ?? '') === 'published' ? 'selected' : '' ?>>Aktif (Terbit)</option>
            <option value="claim_pending" <?= ($filters['status'] ?? '') === 'claim_pending' ? 'selected' : '' ?>>Proses Klaim</option>
            <option value="returned" <?= ($filters['status'] ?? '') === 'returned' ? 'selected' : '' ?>>Sudah Dikembalikan</option>
            <option value="resolved" <?= ($filters['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>Selesai Dikembalikan</option>
          </select>
        </div>

        <div class="col-6 col-md-3">
          <label class="form-label-modern" for="browse-from">Tanggal Dari</label>
          <input type="date" id="browse-from" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>" class="form-control-modern">
        </div>

        <div class="col-6 col-md-3">
          <label class="form-label-modern" for="browse-sort">Urutkan</label>
          <select id="browse-sort" name="sort" class="form-select-modern">
            <option value="latest" <?= ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' ?>>Terbaru Dibuat</option>
            <option value="date_desc" <?= ($filters['sort'] ?? '') === 'date_desc' ? 'selected' : '' ?>>Tanggal Kejadian Terbaru</option>
            <option value="oldest" <?= ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' ?>>Terlama</option>
            <option value="title_asc" <?= ($filters['sort'] ?? '') === 'title_asc' ? 'selected' : '' ?>>Nama Barang (A-Z)</option>
          </select>
        </div>

        <div class="col-6 col-md-6 d-flex justify-content-end gap-2">
          <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary" aria-label="Reset seluruh filter">Reset</a>
          <button type="submit" class="btn-tt btn-tt-primary">Terapkan Filter</button>
        </div>
      </div>
    </div>
  </form>
</section>

<?php if (!empty($activeChipLabels)): ?>
  <div class="filter-chips" aria-label="Filter aktif">
    <span class="tt-muted small fw-semibold">Filter Aktif:</span>
    <?php foreach ($activeChipLabels as $label): ?>
      <span class="filter-chip"><?= e($label) ?></span>
    <?php endforeach; ?>
    <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-ghost btn-tt-sm">Hapus Filter &times;</a>
  </div>
<?php endif; ?>

<?php if (!empty($reportList)): ?>
  <div class="catalog-grid">
    <?php foreach ($reportList as $idx => $item): ?>
      <div class="h-100" data-reveal="up" data-reveal-delay="<?= ($idx % 3) + 1 ?>">
        <?php $report = $item; require dirname(__DIR__) . '/components/item-card.php'; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
<?php else: ?>
  <div class="empty-state">
    <div class="empty-state-icon" aria-hidden="true">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    </div>
    <h2 class="h5 fw-bold mb-1">Tidak Ada Barang yang Cocok</h2>
    <p class="tt-muted small mb-3">Ubah kata kunci pencarian, longgarkan filter tanggal, atau reset seluruh filter aktif.</p>
    <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Reset Pencarian</a>
  </div>
<?php endif; ?>
