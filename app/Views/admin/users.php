<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Pengguna Sistem</h1>
    <p class="text-muted mb-0 small">Daftar sivitas akademika dan administrator yang memiliki hak akses di sistem TitikTemu.</p>
  </div>
</div>

<div class="surface-card mb-4">
  <div class="table-responsive">
    <table class="table-modern">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Peran (Role)</th>
          <th>Kontak</th>
          <th>Status</th>
          <th>Tanggal Bergabung</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td class="font-mono fw-bold text-muted">#<?= $u['id'] ?></td>
            <td><strong class="text-dark font-display"><?= e($u['full_name']) ?></strong></td>
            <td class="small text-muted"><?= e($u['email']) ?></td>
            <td>
              <span class="badge-tag <?= $u['role'] === 'admin' ? 'badge-lost' : 'badge-found' ?>" style="font-size: 0.7rem;">
                <?= strtoupper($u['role']) ?>
              </span>
            </td>
            <td class="small text-muted font-mono"><?= e($u['phone'] ?: '-') ?></td>
            <td>
              <span class="status-chip <?= $u['is_active'] ? 'chip-published' : 'chip-rejected' ?>" style="font-size: 0.72rem;">
                <?= $u['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
              </span>
            </td>
            <td class="small text-muted font-mono text-nowrap"><?= format_date($u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
