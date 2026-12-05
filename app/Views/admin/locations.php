<?php
$totalLocations = (int)($pagination['total'] ?? count($locations));
?>
<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Kelola Lokasi Kampus</h1>
    <p class="tt-muted mb-0 small">Data gedung dan area spesifik untuk pemetaan lokasi kejadian di lingkungan kampus.</p>
  </div>
  <span class="badge-tag badge-neutral font-mono"><?= $totalLocations ?> Lokasi</span>
</div>

<div class="admin-dual-grid">
  <!-- Locations List -->
  <div>
  <section class="surface-card mb-3">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">Daftar Lokasi Kampus Terdaftar</h2>
    </div>
    <div class="table-responsive-wrap">
      <table class="table-modern table-modern--stackable">
        <thead>
          <tr>
            <th>Nama Area / Ruangan</th>
            <th>Gedung</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($locations)): ?>
            <?php foreach ($locations as $loc): ?>
              <tr>
                <td data-label="Area / Ruangan">
                  <strong class="font-display"><?= e($loc['name']) ?></strong>
                  <div class="tt-muted small"><?= e($loc['description'] ?: '-') ?></div>
                </td>
                <td class="small tt-muted font-display" data-label="Gedung"><?= e($loc['building']) ?></td>
                <td class="text-end" data-label="Aksi">
                  <div class="admin-table-actions">
                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                      <form
                        action="<?= url('/admin/locations.php') ?>"
                        method="POST"
                        class="d-inline"
                        data-confirm="Hapus lokasi &quot;<?= e($loc['name']) ?>&quot;?"
                        data-confirm-title="Hapus Lokasi"
                        data-confirm-ok="Ya, Hapus"
                        data-confirm-variant="danger"
                      >
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$loc['id'] ?>">
                        <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Hapus</button>
                      </form>
                    </div>

                    <details class="admin-edit-details text-start">
                      <summary class="btn-tt btn-tt-secondary btn-tt-sm">Edit</summary>
                      <form action="<?= url('/admin/locations.php') ?>" method="POST" class="admin-inset-card mt-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= (int)$loc['id'] ?>">
                        <div class="mb-2">
                          <label class="form-label-modern" for="loc-name-<?= (int)$loc['id'] ?>">Nama Area *</label>
                          <input type="text" id="loc-name-<?= (int)$loc['id'] ?>" name="name" value="<?= e($loc['name']) ?>" class="form-control-modern" required>
                        </div>
                        <div class="mb-2">
                          <label class="form-label-modern" for="loc-bld-<?= (int)$loc['id'] ?>">Gedung *</label>
                          <input type="text" id="loc-bld-<?= (int)$loc['id'] ?>" name="building" value="<?= e($loc['building']) ?>" class="form-control-modern" required>
                        </div>
                        <div class="mb-2">
                          <label class="form-label-modern" for="loc-desc-<?= (int)$loc['id'] ?>">Keterangan</label>
                          <input type="text" id="loc-desc-<?= (int)$loc['id'] ?>" name="description" value="<?= e((string)($loc['description'] ?? '')) ?>" class="form-control-modern">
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
              <td colspan="3" class="text-center py-4 tt-muted small">Belum ada lokasi terdaftar.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php require dirname(__DIR__) . '/components/pagination.php'; ?>
  </div>

  <!-- Add Location Form -->
  <aside class="surface-card admin-sticky-aside">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">Tambah Lokasi Kampus Baru</h2>
    </div>
    <div class="surface-card-body">
      <form action="<?= url('/admin/locations.php') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">

        <div class="mb-3">
          <label class="form-label-modern" for="loc-name">Nama Spesifik Ruangan / Area *</label>
          <input type="text" id="loc-name" name="name" placeholder="Misal: Selasar Perpustakaan Lantai 1" class="form-control-modern" required>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="loc-building">Nama Gedung Utama *</label>
          <input type="text" id="loc-building" name="building" placeholder="Misal: Gedung Kuliah Umum" class="form-control-modern" required>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="loc-desc">Keterangan Tambahan</label>
          <textarea id="loc-desc" name="description" placeholder="Petunjuk khusus lokasi (dekat tangga, lobi, dsb.)..." class="form-control-modern" rows="3"></textarea>
        </div>

        <button type="submit" class="btn-tt btn-tt-primary w-100">Tambah Lokasi</button>
      </form>
    </div>
  </aside>
</div>
