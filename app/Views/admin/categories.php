<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Kelola Kategori Barang</h1>
    <p class="text-muted mb-0 small">Kategori membantu penataan indeks arsip barang hilang dan temuan di kampus.</p>
  </div>
</div>

<div class="row g-4">
  <!-- Categories List -->
  <div class="col-12 col-lg-7">
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Daftar Kategori Aktif</h2>
      </div>
      <div class="table-responsive">
        <table class="table-modern">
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
                  <strong class="text-dark font-display"><?= e($cat['name']) ?></strong>
                  <div class="font-mono text-muted" style="font-size: 0.72rem;"><?= e($cat['slug']) ?></div>
                </td>
                <td class="small text-muted"><?= e($cat['description'] ?: '-') ?></td>
                <td class="text-end text-nowrap">
                  <form action="<?= url('/admin/categories.php') ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?');" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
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

  <!-- Add Category Form -->
  <div class="col-12 col-lg-5">
    <div class="surface-card sticky-top" style="top: 80px;">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Tambah Kategori Baru</h2>
      </div>
      <div class="p-4">
        <form action="<?= url('/admin/categories.php') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="create">

          <div class="mb-3">
            <label class="form-label-modern" for="cat-name">Nama Kategori *</label>
            <input type="text" id="cat-name" name="name" placeholder="Misal: Perlengkapan Medis Pribadi" class="form-control-modern" required>
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="cat-desc">Deskripsi Kategori</label>
            <textarea id="cat-desc" name="description" placeholder="Penjelasan barang yang termasuk dalam kategori ini..." class="form-control-modern" rows="3"></textarea>
          </div>

          <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center py-2">Tambah Kategori</button>
        </form>
      </div>
    </div>
  </div>
</div>
