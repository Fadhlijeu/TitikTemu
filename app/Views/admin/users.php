<?php
$currentAdminId = (int)(\App\Core\Auth::id() ?? 0);
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Pengguna Sistem</h1>
    <p class="tt-muted mb-0 small">Kelola akses akun sivitas akademika dan administrator yang terdaftar di TitikTemu.</p>
  </div>
  <span class="badge-tag badge-neutral font-mono"><?= count($users) ?> Akun Terdaftar</span>
</div>

<div class="surface-card mb-4">
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Peran (Role)</th>
          <th>Kontak</th>
          <th>Status</th>
          <th>Bergabung</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <?php
          $uid = (int)$u['id'];
          $isActive = (int)($u['is_active'] ?? 1) === 1;
          $isSelf = $uid === $currentAdminId;
          ?>
          <tr>
            <td class="font-mono fw-bold tt-muted" data-label="ID">#<?= $uid ?></td>
            <td data-label="Nama"><strong class="font-display"><?= e($u['full_name']) ?></strong></td>
            <td class="small tt-muted" data-label="Email"><?= e($u['email']) ?></td>
            <td data-label="Peran">
              <span class="badge-tag <?= $u['role'] === 'admin' ? 'badge-lost' : 'badge-found' ?>">
                <?= strtoupper((string)$u['role']) ?>
              </span>
            </td>
            <td class="small tt-muted font-mono" data-label="Kontak"><?= e($u['phone'] ?: '-') ?></td>
            <td data-label="Status">
              <span class="status-chip <?= $isActive ? 'chip-published' : 'chip-rejected' ?>">
                <?= $isActive ? 'AKTIF' : 'NONAKTIF' ?>
              </span>
            </td>
            <td class="small tt-muted font-mono text-nowrap" data-label="Bergabung"><?= format_date($u['created_at']) ?></td>
            <td class="text-end text-nowrap" data-label="Aksi">
              <?php if ($isSelf): ?>
                <span class="badge-tag badge-neutral">Akun Anda</span>
              <?php else: ?>
                <form
                  action="<?= url('/admin/users.php') ?>"
                  method="POST"
                  class="d-inline"
                  data-confirm="<?= $isActive ? 'Nonaktifkan akun ' . e($u['full_name']) . '? Sesi aktif pengguna ini akan segera dihentikan.' : 'Aktifkan kembali akun ' . e($u['full_name']) . '?' ?>"
                  data-confirm-title="<?= $isActive ? 'Nonaktifkan Pengguna' : 'Aktifkan Pengguna' ?>"
                  data-confirm-ok="<?= $isActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' ?>"
                  data-confirm-variant="<?= $isActive ? 'danger' : 'primary' ?>"
                >
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="toggle_active">
                  <input type="hidden" name="user_id" value="<?= $uid ?>">
                  <button type="submit" class="btn-tt btn-tt-sm <?= $isActive ? 'btn-tt-danger' : 'btn-tt-primary' ?>">
                    <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
