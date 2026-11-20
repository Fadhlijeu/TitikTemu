<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Katalog Arsip Kampus</span>
  <h1 class="font-display" style="font-size: 2.5rem; color: var(--color-ink);">Daftar Barang Hilang & Temuan</h1>
  <p style="color: var(--color-ink-light); font-size: 0.95rem;">
    Gunakan kolom pencarian atau filter terstruktur untuk menemukan barang berdasarkan kategori, lokasi gedung, atau warna.
  </p>
</div>

<!-- Search & Filter Controls -->
<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
  <form action="<?= url('/browse.php') ?>" method="GET">
    <!-- Row 1: Keyword & Type Selector -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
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
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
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

    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.5rem; border-top: 1px solid var(--color-border-subtle);">
      <div style="font-size: 0.82rem; color: var(--color-muted);">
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
    <div style="width: 56px; height: 56px; margin: 0 auto 1rem; border-radius: 50%; background: var(--color-paper); display: flex; align-items: center; justify-content: center; color: var(--color-muted);">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    </div>
    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Tidak Ada Laporan yang Cocok</h3>
    <p style="color: var(--color-muted); max-width: 480px; margin: 0 auto 1.5rem; font-size: 0.92rem;">
      Kami tidak menemukan laporan barang yang sesuai dengan kriteria filter pencarian Anda. Coba gunakan kata kunci yang lebih umum atau reset filter.
    </p>
    <a href="<?= url('/browse.php') ?>" class="btn btn-secondary btn-sm">Reset Semua Filter</a>
  </div>
<?php endif; ?>
