<?php
$totalCategories = (int)($pagination['total'] ?? count($categories));
?>
<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Kelola Kategori Barang</h1>
    <p class="tt-muted mb-0 small">Kategori membantu penataan indeks arsip barang hilang dan temuan di kampus.</p>
  </div>
  <span class="badge-tag badge-neutral font-mono"><?= $totalCategories ?> Kategori</span>
</div>

<div class="admin-dual-grid">
  <!-- Categories List -->
  <div>
  <section class="surface-card mb-3">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">Daftar Kategori Aktif</h2>
    </div>
    <div class="table-responsive-wrap">
      <table class="table-modern table-modern--stackable">
        <thead>
          <tr>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
              <tr>
                <td data-label="Kategori">
                  <strong class="font-display"><?= e($cat['name']) ?></strong>
                  <div class="item-card-ref"><?= e($cat['slug']) ?></div>
                </td>
                <td class="small tt-muted" data-label="Deskripsi"><?= e($cat['description'] ?: '-') ?></td>
                <td class="text-end" data-label="Aksi">
                  <div class="admin-table-actions">
                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                      <form
                        action="<?= url('/admin/categories.php') ?>"
                        method="POST"
                        class="d-inline"
                        data-confirm="Hapus kategori &quot;<?= e($cat['name']) ?>&quot;?"
                        data-confirm-title="Hapus Kategori"
                        data-confirm-ok="Ya, Hapus"
                        data-confirm-variant="danger"
                      >
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                        <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Hapus</button>
                      </form>
                    </div>

                    <details class="admin-edit-details text-start">
                      <summary class="btn-tt btn-tt-secondary btn-tt-sm">Edit</summary>
                      <form action="<?= url('/admin/categories.php') ?>" method="POST" class="admin-inset-card mt-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                        <div class="mb-2">
                          <label class="form-label-modern" for="cat-name-<?= (int)$cat['id'] ?>">Nama *</label>
                          <input type="text" id="cat-name-<?= (int)$cat['id'] ?>" name="name" value="<?= e($cat['name']) ?>" maxlength="80" class="form-control-modern" required>
                        </div>
                        <div class="mb-2">
                          <label class="form-label-modern" for="cat-desc-<?= (int)$cat['id'] ?>">Deskripsi</label>
                          <input type="text" id="cat-desc-<?= (int)$cat['id'] ?>" name="description" value="<?= e((string)($cat['description'] ?? '')) ?>" class="form-control-modern">
                        </div>
                        <button type="submit" class="btn-tt btn-tt-primary btn-tt-sm w-100">Simpan Perubahan</button>
                      </form>
                    </details>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3" class="text-center py-4 tt-muted small">Belum ada kategori terdaftar.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
  </div>

  <!-- Add Category Form -->
  <aside class="surface-card admin-sticky-aside">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">Tambah Kategori Baru</h2>
    </div>
    <div class="surface-card-body">
      <form action="<?= url('/admin/categories.php') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">

        <div class="mb-3">
          <label class="form-label-modern" for="cat-name">Nama Kategori *</label>
          <input type="text" id="cat-name" name="name" placeholder="Misal: Perlengkapan Medis Pribadi" maxlength="80" class="form-control-modern" required>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="cat-desc">Deskripsi Kategori</label>
          <textarea id="cat-desc" name="description" placeholder="Penjelasan barang yang termasuk dalam kategori ini..." class="form-control-modern" rows="3"></textarea>
        </div>

        <button type="submit" class="btn-tt btn-tt-primary w-100">Tambah Kategori</button>
      </form>
    </div>
  </aside>
</div>
