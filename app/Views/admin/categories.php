<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Kelola Kategori Barang</h1>
    <p class="text-secondary mb-0 small">Kategori membantu penataan indeks arsip barang hilang dan temuan di kampus.</p>
  </div>
</div>

<div class="row g-4">
  <!-- Categories List -->
  <div class="col-12 col-lg-7">
    <div class="card mb-4">
      <div class="card-header">
        Daftar Kategori Aktif
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Nama Kategori</th>
              <th>Deskripsi</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $cat): ?>
              <tr>
                <td>
                  <strong class="text-dark"><?= e($cat['name']) ?></strong>
                  <div class="font-monospace text-secondary" style="font-size: 0.72rem;"><?= e($cat['slug']) ?></div>
                </td>
                <td class="small text-secondary"><?= e($cat['description'] ?: '-') ?></td>
                <td class="text-end text-nowrap">
                  <form action="<?= url('/admin/categories.php') ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?');" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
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

  <!-- Add Category Form -->
  <div class="col-12 col-lg-5">
    <div class="card sticky-top" style="top: 80px;">
      <div class="card-header">
        Tambah Kategori Baru
      </div>
      <div class="card-body p-3">
        <form action="<?= url('/admin/categories.php') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="create">

          <div class="mb-3">
            <label class="form-label small fw-semibold text-dark" for="cat-name">Nama Kategori *</label>
            <input type="text" id="cat-name" name="name" placeholder="Misal: Perlengkapan Medis Pribadi" class="form-control form-control-sm" required>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-dark" for="cat-desc">Deskripsi Kategori</label>
            <textarea id="cat-desc" name="description" placeholder="Penjelasan barang yang termasuk dalam kategori ini..." class="form-control form-control-sm" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold py-2">Tambah Kategori</button>
        </form>
      </div>
    </div>
  </div>
</div>
