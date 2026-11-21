<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Kelola Lokasi Kampus</h1>
    <p class="text-muted mb-0 small">Data gedung dan area spesifik untuk pemetaan lokasi kejadian di lingkungan kampus.</p>
  </div>
</div>

<div class="row g-4">
  <!-- Locations List -->
  <div class="col-12 col-lg-7">
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Daftar Lokasi Kampus Terdaftar</h2>
      </div>
      <div class="table-responsive">
        <table class="table-modern">
          <thead>
            <tr>
              <th>Nama Area / Ruangan</th>
              <th>Gedung</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($locations as $loc): ?>
              <tr>
                <td>
                  <strong class="text-dark font-display"><?= e($loc['name']) ?></strong>
                  <div class="text-muted small"><?= e($loc['description'] ?: '-') ?></div>
                </td>
                <td class="small text-muted font-display"><?= e($loc['building']) ?></td>
                <td class="text-end text-nowrap">
                  <form action="<?= url('/admin/locations.php') ?>" method="POST" onsubmit="return confirm('Hapus lokasi ini?');" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $loc['id'] ?>">
                    <button type="submit" class="btn-tactile btn-tactile-sm" style="color: #b63a18; border-color: #f9d3c5; background: #fff5f5;">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Location Form -->
  <div class="col-12 col-lg-5">
    <div class="surface-card sticky-top" style="top: 80px;">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Tambah Lokasi Kampus Baru</h2>
      </div>
      <div class="p-4">
        <form action="<?= url('/admin/locations.php') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="create">

          <div class="mb-3">
            <label class="form-label-modern" for="loc-name">Nama Spesifik Ruangan / Area *</label>
            <input type="text" id="loc-name" name="name" placeholder="Misal: Selasar Perpustakaan Lantai 1" class="form-control-modern" required>
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="loc-building">Nama Gedung Utama *</label>
            <input type="text" id="loc-building" name="building" placeholder="Misal: Gedung Rektorat / Gedung Kuliah Terpadu" class="form-control-modern" required>
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="loc-desc">Keterangan Tambahan</label>
            <textarea id="loc-desc" name="description" placeholder="Petunjuk khusus lokasi (dekat tangga, lobi, dsb.)..." class="form-control-modern" rows="3"></textarea>
          </div>

          <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center py-2">Tambah Lokasi</button>
        </form>
      </div>
    </div>
  </div>
</div>
