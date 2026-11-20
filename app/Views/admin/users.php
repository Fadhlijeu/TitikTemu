<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Keamanan & Otorisasi</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Pengguna Sistem</h1>
    <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.4rem;">
      Daftar sivitas akademika dan administrator yang memiliki hak akses di sistem TitikTemu.
    </p>
  </div>
</div>

<div class="card reveal-fade-up" style="padding: 1.5rem;">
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
            <td style="font-family: var(--tt-font-mono); font-weight: 700;">#<?= $u['id'] ?></td>
            <td><strong style="color: var(--tt-ink);"><?= e($u['full_name']) ?></strong></td>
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
            <td style="white-space: nowrap;"><?= format_date($u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
