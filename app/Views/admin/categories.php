<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Master Referensi</span>
  <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Kelola Kategori Barang</h1>
  <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.4rem;">
    Kategori membantu penataan indeks arsip barang hilang dan temuan di kampus.
  </p>
</div>

<div class="admin-dual-grid">
  <!-- Categories List -->
  <div class="card reveal-fade-up" style="padding: 1.5rem;">
    <h3 style="font-size: 1.18rem; margin-bottom: 1.25rem; color: var(--tt-ink);">Daftar Kategori Aktif</h3>

    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
            <tr>
              <td>
                <strong style="color: var(--tt-ink);"><?= e($cat['name']) ?></strong>
                <div style="font-family: var(--tt-font-mono); font-size: 0.72rem; color: var(--tt-muted);"><?= e($cat['slug']) ?></div>
              </td>
              <td style="font-size: 0.84rem; color: var(--tt-ink-light);"><?= e($cat['description'] ?: '-') ?></td>
              <td style="text-align: right; white-space: nowrap;">
                <form action="<?= url('/admin/categories.php') ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?');" style="display: inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Category Form -->
  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 1.75rem); height: fit-content; position: sticky; top: calc(var(--tt-header-height) + 1.5rem);">
    <h3 style="font-size: 1.18rem; margin-bottom: 1.25rem; color: var(--tt-ink);">Tambah Kategori Baru</h3>

    <form action="<?= url('/admin/categories.php') ?>" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">

      <div class="form-group">
        <label class="form-label" for="cat-name">Nama Kategori *</label>
        <input type="text" id="cat-name" name="name" placeholder="Misal: Perlengkapan Medis Pribadi" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="cat-desc">Deskripsi Kategori</label>
        <textarea id="cat-desc" name="description" placeholder="Penjelasan barang apa saja yang termasuk dalam kategori ini..." class="form-control" style="min-height: 80px;"></textarea>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Tambah Kategori</button>
    </form>
  </div>
</div>
