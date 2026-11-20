<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700;">Katalog Arsip Kampus</span>
  <h1 class="font-display" style="font-size: clamp(2rem, 3.5vw, 2.6rem); color: var(--tt-ink);">Daftar Barang Hilang & Temuan</h1>
  <p style="color: var(--tt-ink-light); font-size: 0.95rem;">
    Gunakan kolom pencarian atau filter terstruktur untuk menemukan barang berdasarkan kategori, lokasi gedung, atau warna.
  </p>
</div>

<!-- Mobile Filter Toggle Button (< 768px) -->
<div style="margin-bottom: 1rem; display: none;" id="mobile-filter-wrapper">
  <button type="button" class="btn btn-secondary btn-block" id="filter-mobile-toggle" aria-expanded="false" aria-controls="filter-panel" style="justify-content: space-between;">
    <span style="display: flex; align-items: center; gap: 0.5rem;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
      <span class="filter-toggle-text">Buka Filter Pencarian</span>
    </span>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
  </button>
</div>

<style>
  @media (max-width: 768px) {
    #mobile-filter-wrapper { display: block !important; }
    #filter-panel { display: none; }
    #filter-panel.is-open { display: block !important; }
  }
</style>

<!-- Search & Filter Controls -->
<div class="card" id="filter-panel" style="padding: 1.5rem; margin-bottom: 2rem;">
  <form action="<?= url('/browse.php') ?>" method="GET">
    <!-- Row 1: Keyword & Type Selector -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
      <div>
        <label class="form-label">Kata Kunci Pencarian</label>
        <div style="display: flex; gap: 0.5rem;">
          <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Nama barang, merek, ciri-ciri..." class="form-control">
          <?php if (!empty($filters['q'])): ?>
            <a href="<?= url('/browse.php') ?>" class="btn btn-secondary btn-sm" style="align-self: center;">Reset</a>
          <?php endif; ?>
        </div>
      </div>

      <div>
        <label class="form-label">Jenis Laporan</label>
        <select name="type" class="form-control" onchange="this.form.submit()">
          <option value="">Semua (Hilang & Temuan)</option>
          <option value="lost" <?= $filters['type'] === 'lost' ? 'selected' : '' ?>>Barang Hilang Saja</option>
          <option value="found" <?= $filters['type'] === 'found' ? 'selected' : '' ?>>Barang Temuan Saja</option>
        </select>
      </div>
    </div>

    <!-- Row 2: Category, Location, Color, Sort -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.25rem;">
      <div>
        <label class="form-label">Kategori</label>
        <select name="category" class="form-control">
          <option value="">Semua Kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?>>
              <?= e($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label class="form-label">Lokasi Gedung</label>
        <select name="location" class="form-control">
          <option value="">Semua Lokasi</option>
          <?php foreach ($locations as $loc): ?>
            <option value="<?= $loc['id'] ?>" <?= $filters['location_id'] == $loc['id'] ? 'selected' : '' ?>>
              <?= e($loc['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label class="form-label">Warna Barang</label>
        <input type="text" name="color" value="<?= e($filters['color']) ?>" placeholder="Misal: Hitam, Biru" class="form-control">
      </div>

      <div>
        <label class="form-label">Urutkan Berdasarkan</label>
        <select name="sort" class="form-control">
          <option value="latest" <?= $filters['sort'] === 'latest' ? 'selected' : '' ?>>Paling Baru Dibuat</option>
          <option value="date_desc" <?= $filters['sort'] === 'date_desc' ? 'selected' : '' ?>>Tanggal Kejadian Terkini</option>
          <option value="oldest" <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Paling Lama</option>
          <option value="title_asc" <?= $filters['sort'] === 'title_asc' ? 'selected' : '' ?>>Nama (A - Z)</option>
        </select>
      </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.75rem; border-top: 1px solid var(--tt-border-subtle); flex-wrap: wrap; gap: 0.75rem;">
      <div style="font-size: 0.85rem; color: var(--tt-muted);">
        Menampilkan <strong><?= count($results['items']) ?></strong> dari <strong><?= $results['total'] ?></strong> laporan arsip
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
    </div>
  </form>
</div>

<!-- Results Grid -->
<?php if (!empty($results['items'])): ?>
  <div class="grid-catalog">
    <?php foreach ($results['items'] as $item): ?>
      <?php require dirname(__DIR__) . '/components/item-card.php'; ?>
    <?php endforeach; ?>
  </div>

  <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
<?php else: ?>
  <div class="card" style="padding: 4rem 2rem; text-align: center;">
    <div style="width: 56px; height: 56px; margin: 0 auto 1rem; border-radius: 50%; background: var(--tt-bg); display: flex; align-items: center; justify-content: center; color: var(--tt-muted);">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    </div>
    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Tidak Ada Laporan yang Cocok</h3>
    <p style="color: var(--tt-muted); max-width: 480px; margin: 0 auto 1.5rem; font-size: 0.92rem;">
      Kami tidak menemukan laporan barang yang sesuai dengan kriteria filter pencarian Anda. Coba gunakan kata kunci yang lebih umum atau reset filter.
    </p>
    <a href="<?= url('/browse.php') ?>" class="btn btn-secondary btn-sm">Reset Semua Filter</a>
  </div>
<?php endif; ?>
