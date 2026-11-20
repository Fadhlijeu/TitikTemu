<div style="margin-bottom: 2rem;">
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Keamanan & Otorisasi</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Pengguna Sistem</h1>
</div>

<div class="card" style="padding: 1.5rem;">
  <div class="table-wrapper">
    <table class="data-table">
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
            <td style="font-family: var(--font-mono); font-weight: 700;">#<?= $u['id'] ?></td>
            <td><strong><?= e($u['full_name']) ?></strong></td>
            <td><?= e($u['email']) ?></td>
            <td>
              <span class="status-badge <?= $u['role'] === 'admin' ? 'badge-published' : 'badge-neutral' ?>">
                <?= strtoupper($u['role']) ?>
              </span>
            </td>
            <td><?= e($u['phone'] ?: '-') ?></td>
            <td>
              <span style="color: <?= $u['is_active'] ? '#137333' : '#c5221f' ?>; font-weight: 700; font-size: 0.8rem;">
                <?= $u['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
              </span>
            </td>
            <td><?= format_date($u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
