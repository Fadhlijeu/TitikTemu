<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Master Referensi</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Kelola Lokasi Kampus</h1>
  <p style="color: var(--color-ink-light); font-size: 0.92rem;">
    Data gedung dan area spesifik untuk pemetaan lokasi kejadian di lingkungan kampus.
  </p>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
  <!-- Locations List -->
  <div class="card" style="padding: 1.5rem;">
    <h3 style="font-size: 1.15rem; margin-bottom: 1rem;">Daftar Lokasi Kampus Terdaftar</h3>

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
                <strong><?= e($loc['name']) ?></strong>
                <div style="font-size: 0.78rem; color: var(--color-muted);"><?= e($loc['description'] ?: '-') ?></div>
              </td>
              <td><?= e($loc['building']) ?></td>
              <td style="text-align: right;">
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
  <div class="card" style="padding: 1.75rem; height: fit-content;">
    <h3 style="font-size: 1.15rem; margin-bottom: 1rem;">Tambah Lokasi Kampus Baru</h3>

    <form action="<?= url('/admin/locations.php') ?>" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">

      <div class="form-group">
        <label class="form-label">Nama Spesifik Ruangan / Area *</label>
        <input type="text" name="name" placeholder="Misal: Selasar Perpustakaan Lantai 1" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Nama Gedung Utama *</label>
        <input type="text" name="building" placeholder="Misal: Gedung Rektorat / Gedung Kuliah Terpadu" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Keterangan Tambahan</label>
        <textarea name="description" placeholder="Petunjuk khusus lokasi (dekat tangga, lobi, dsb.)..." class="form-control"></textarea>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%;">Tambah Lokasi</button>
    </form>
  </div>
</div>
