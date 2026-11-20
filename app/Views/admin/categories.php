<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Master Referensi</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Kelola Kategori Barang</h1>
  <p style="color: var(--color-ink-light); font-size: 0.92rem;">
    Kategori membantu penataan indeks arsip barang hilang dan temuan di kampus.
  </p>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
  <!-- Categories List -->
  <div class="card" style="padding: 1.5rem;">
    <h3 style="font-size: 1.15rem; margin-bottom: 1rem;">Daftar Kategori Aktif</h3>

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
                <strong><?= e($cat['name']) ?></strong>
                <div style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--color-muted);"><?= e($cat['slug']) ?></div>
              </td>
              <td style="font-size: 0.82rem; color: var(--color-ink-light);"><?= e($cat['description'] ?: '-') ?></td>
              <td style="text-align: right;">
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
  <div class="card" style="padding: 1.75rem; height: fit-content;">
    <h3 style="font-size: 1.15rem; margin-bottom: 1rem;">Tambah Kategori Baru</h3>

    <form action="<?= url('/admin/categories.php') ?>" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create">

      <div class="form-group">
        <label class="form-label">Nama Kategori *</label>
        <input type="text" name="name" placeholder="Misal: Perlengkapan Medis Pribadi" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi Kategori</label>
        <textarea name="description" placeholder="Penjelasan barang apa saja yang termasuk dalam kategori ini..." class="form-control"></textarea>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%;">Tambah Kategori</button>
    </form>
  </div>
</div>
