<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark mb-1">Pengguna Sistem</h1>
    <p class="text-secondary mb-0 small">Daftar sivitas akademika dan administrator yang memiliki hak akses di sistem TitikTemu.</p>
  </div>
</div>

<div class="card mb-4">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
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
            <td class="font-monospace fw-bold text-secondary">#<?= $u['id'] ?></td>
            <td><strong class="text-dark"><?= e($u['full_name']) ?></strong></td>
            <td class="small text-secondary"><?= e($u['email']) ?></td>
            <td>
              <span class="badge <?= $u['role'] === 'admin' ? 'bg-primary' : 'bg-secondary' ?>">
                <?= strtoupper($u['role']) ?>
              </span>
            </td>
            <td class="small text-secondary"><?= e($u['phone'] ?: '-') ?></td>
            <td>
              <span class="badge <?= $u['is_active'] ? 'bg-success' : 'bg-danger' ?>">
                <?= $u['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
              </span>
            </td>
            <td class="small text-secondary text-nowrap"><?= format_date($u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
