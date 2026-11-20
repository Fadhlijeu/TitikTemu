<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Master Referensi</span>
  <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Kelola Lokasi Kampus</h1>
  <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.4rem;">
    Data gedung dan area spesifik untuk pemetaan lokasi kejadian di lingkungan kampus.
  </p>
</div>

<div class="admin-dual-grid">
  <!-- Locations List -->
  <div class="card reveal-fade-up" style="padding: 1.5rem;">
    <h3 style="font-size: 1.18rem; margin-bottom: 1.25rem; color: var(--tt-ink);">Daftar Lokasi Kampus Terdaftar</h3>

    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama Area / Ruangan</th>
            <th>Gedung</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($locations as $loc): ?>
            <tr>
              <td>
                <strong style="color: var(--tt-ink);"><?= e($loc['name']) ?></strong>
                <div style="font-size: 0.78rem; color: var(--tt-muted);"><?= e($loc['description'] ?: '-') ?></div>
              </td>
              <td><?= e($loc['building']) ?></td>
              <td style="text-align: right; white-space: nowrap;">
                <form action="<?= url('/admin/locations.php') ?>" method="POST" onsubmit="return confirm('Hapus lokasi ini?');" style="display: inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $loc['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Location Form -->
  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 1.75rem); height: fit-content; position: sticky; top: calc(var(--tt-header-height) + 1.5rem);">
    <h3 style="font-size: 1.18rem; margin-bottom: 1.25rem; color: var(--tt-ink);">Tambah Lokasi Kampus Baru</h3>

    <form action="<?= url('/admin/locations.php') ?>" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">

      <div class="form-group">
        <label class="form-label" for="loc-name">Nama Spesifik Ruangan / Area *</label>
        <input type="text" id="loc-name" name="name" placeholder="Misal: Selasar Perpustakaan Lantai 1" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="loc-building">Nama Gedung Utama *</label>
        <input type="text" id="loc-building" name="building" placeholder="Misal: Gedung Rektorat / Gedung Kuliah Terpadu" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="loc-desc">Keterangan Tambahan</label>
        <textarea id="loc-desc" name="description" placeholder="Petunjuk khusus lokasi (dekat tangga, lobi, dsb.)..." class="form-control" style="min-height: 80px;"></textarea>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Tambah Lokasi</button>
    </form>
  </div>
</div>
