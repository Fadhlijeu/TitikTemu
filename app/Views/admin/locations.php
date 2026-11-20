<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Kelola Lokasi Kampus</h1>
    <p class="text-secondary mb-0 small">Data gedung dan area spesifik untuk pemetaan lokasi kejadian di lingkungan kampus.</p>
  </div>
</div>

<div class="row g-4">
  <!-- Locations List -->
  <div class="col-12 col-lg-7">
    <div class="card mb-4">
      <div class="card-header">
        Daftar Lokasi Kampus Terdaftar
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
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
                  <strong class="text-dark"><?= e($loc['name']) ?></strong>
                  <div class="text-secondary small"><?= e($loc['description'] ?: '-') ?></div>
                </td>
                <td class="small text-secondary"><?= e($loc['building']) ?></td>
                <td class="text-end text-nowrap">
                  <form action="<?= url('/admin/locations.php') ?>" method="POST" onsubmit="return confirm('Hapus lokasi ini?');" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $loc['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 0.78rem;">Hapus</button>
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
    <div class="card sticky-top" style="top: 80px;">
      <div class="card-header">
        Tambah Lokasi Kampus Baru
      </div>
      <div class="card-body p-3">
        <form action="<?= url('/admin/locations.php') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="create">

          <div class="mb-3">
            <label class="form-label small fw-semibold text-dark" for="loc-name">Nama Spesifik Ruangan / Area *</label>
            <input type="text" id="loc-name" name="name" placeholder="Misal: Selasar Perpustakaan Lantai 1" class="form-control form-control-sm" required>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-dark" for="loc-building">Nama Gedung Utama *</label>
            <input type="text" id="loc-building" name="building" placeholder="Misal: Gedung Rektorat / Gedung Kuliah Terpadu" class="form-control form-control-sm" required>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-dark" for="loc-desc">Keterangan Tambahan</label>
            <textarea id="loc-desc" name="description" placeholder="Petunjuk khusus lokasi (dekat tangga, lobi, dsb.)..." class="form-control form-control-sm" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold py-2">Tambah Lokasi</button>
        </form>
      </div>
    </div>
  </div>
</div>
