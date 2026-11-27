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
    $activeChipLabels['status'] = 'Status: ' . str_replace('_', ' ', $filters['status']);
}
if (!empty($filters['date_from'])) {
    $activeChipLabels['date_from'] = 'Dari: ' . $filters['date_from'];
}
if (!empty($filters['date_to'])) {
    $activeChipLabels['date_to'] = 'Sampai: ' . $filters['date_to'];
}
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold mb-1 font-display">Katalog Barang Kampus</h1>
    <p class="tt-muted mb-0 small">Telusuri seluruh laporan kehilangan dan penemuan barang resmi di lingkungan kampus.</p>
  </div>
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <span class="status-chip chip-published font-mono">
      <?= $totalCount ?> Laporan Terdaftar
    </span>
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-lost btn-tt-sm">+ Lapor Hilang</a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tt btn-tt-primary btn-tt-sm">+ Lapor Temuan</a>
  </div>
</div>

<!-- Unified Search & Advanced Filter Panel -->
<section class="filter-panel" aria-label="Filter pencarian katalog">
  <form action="<?= url('/browse.php') ?>" method="GET">
    <div class="row g-3 mb-3">
      <div class="col-12 col-md-4">
        <label class="form-label-modern" for="browse-q">Kata Kunci Barang / Referensi</label>
        <input type="text" id="browse-q" name="q" value="<?= e($filters['q'] ?? '') ?>" class="form-control-modern" placeholder="Laptop, tumbler, kunci, TT-2026...">
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label-modern" for="browse-type">Jenis</label>
        <select id="browse-type" name="type" class="form-select-modern">
          <option value="">Semua Jenis</option>
          <option value="lost" <?= ($filters['type'] ?? '') === 'lost' ? 'selected' : '' ?>>Barang Hilang</option>
          <option value="found" <?= ($filters['type'] ?? '') === 'found' ? 'selected' : '' ?>>Barang Temuan</option>
        </select>
      </div>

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

      <div class="col-12 col-md-3">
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
    </div>

    <div class="row g-3 align-items-end">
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
          <option value="">Semua Status Publik</option>
          <option value="published" <?= ($filters['status'] ?? '') === 'published' ? 'selected' : '' ?>>Terbit (Aktif)</option>
          <option value="claim_pending" <?= ($filters['status'] ?? '') === 'claim_pending' ? 'selected' : '' ?>>Klaim Diproses</option>
          <option value="returned" <?= ($filters['status'] ?? '') === 'returned' ? 'selected' : '' ?>>Sudah Dikembalikan</option>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label-modern" for="browse-from">Tanggal Dari</label>
        <input type="date" id="browse-from" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>" class="form-control-modern">
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label-modern" for="browse-sort">Urutkan</label>
        <select id="browse-sort" name="sort" class="form-select-modern">
          <option value="latest" <?= ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' ?>>Terbaru Dibuat</option>
          <option value="date_desc" <?= ($filters['sort'] ?? '') === 'date_desc' ? 'selected' : '' ?>>Tanggal Kejadian Terbaru</option>
          <option value="oldest" <?= ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' ?>>Terlama</option>
          <option value="title_asc" <?= ($filters['sort'] ?? '') === 'title_asc' ? 'selected' : '' ?>>Nama Barang (A-Z)</option>
        </select>
      </div>

      <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn-tt btn-tt-primary flex-grow-1">Terapkan</button>
        <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary" aria-label="Reset seluruh filter">Reset</a>
      </div>
    </div>
  </form>
</section>

<?php if (!empty($activeChipLabels)): ?>
  <div class="filter-chips" aria-label="Filter aktif">
    <span class="tt-muted small fw-semibold">Filter Aktif:</span>
    <?php foreach ($activeChipLabels as $paramKey => $chipLabel): ?>
      <?php
      $removeParams = $_GET;
      unset($removeParams[$paramKey], $removeParams['page']);
      $removeUrl = url('/browse.php') . (!empty($removeParams) ? '?' . http_build_query($removeParams) : '');
      ?>
      <a href="<?= e($removeUrl) ?>" class="filter-chip" title="Hapus filter <?= e($chipLabel) ?>">
        <span><?= e($chipLabel) ?></span>
        <span aria-hidden="true">&times;</span>
      </a>
    <?php endforeach; ?>
    <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-ghost btn-tt-sm">Hapus Semua Filter</a>
  </div>
<?php endif; ?>

<?php if (!empty($reportList)): ?>
  <div class="discovery-grid">
    <?php foreach ($reportList as $item): ?>
      <?php
      $report = $item;
      require dirname(__DIR__) . '/components/item-card.php';
      ?>
    <?php endforeach; ?>
  </div>

  <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
<?php else: ?>
  <div class="empty-state">
    <div class="empty-state-icon">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    </div>
    <h2 class="empty-state-title">Tidak Ada Laporan yang Cocok</h2>
    <p class="empty-state-desc">
      Coba perluas kata kunci pencarian, hapus salah satu filter gedung/warna, atau buat laporan kehilangan baru agar sistem otomatis mencocokkan.
    </p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Reset Filter Pencarian</a>
      <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-primary btn-tt-sm">Buat Laporan Kehilangan</a>
    </div>
  </div>
<?php endif; ?>
