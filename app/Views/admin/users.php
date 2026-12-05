<?php
$currentAdminId = (int)(\App\Core\Auth::id() ?? 0);
$totalUsers = (int)($pagination['total'] ?? count($users));
$userFilters = $filters ?? ['q' => '', 'role' => ''];
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Pengguna Sistem</h1>
    <p class="tt-muted mb-0 small">Kelola akses akun sivitas akademika dan administrator yang terdaftar di TitikTemu.</p>
  </div>
  <span class="badge-tag badge-neutral font-mono"><?= $totalUsers ?> Akun Terdaftar</span>
</div>

<section class="filter-panel" aria-label="Cari dan saring pengguna">
  <form action="<?= url('/admin/users.php') ?>" method="GET" class="row g-2 align-items-end">
    <div class="col-12 col-md-6">
      <label class="form-label-modern" for="adm-usr-q">Cari Nama / Email / HP</label>
      <input type="text" id="adm-usr-q" name="q" value="<?= e($userFilters['q'] ?? '') ?>" placeholder="Nama mahasiswa, email, atau nomor..." class="form-control-modern">
    </div>
    <div class="col-6 col-md-3">
      <label class="form-label-modern" for="adm-usr-role">Peran</label>
      <select id="adm-usr-role" name="role" class="form-select-modern">
        <option value="">Semua Peran</option>
        <option value="student" <?= ($userFilters['role'] ?? '') === 'student' ? 'selected' : '' ?>>Mahasiswa (Student)</option>
        <option value="admin" <?= ($userFilters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrator</option>
      </select>
    </div>
    <div class="col-6 col-md-3 d-flex gap-2">
      <button type="submit" class="btn-tt btn-tt-primary flex-grow-1">Cari</button>
      <a href="<?= url('/admin/users.php') ?>" class="btn-tt btn-tt-secondary">Reset</a>
    </div>
  </form>
</section>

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
            <td class="font-mono fw-bold tt-muted tt-col-ref" data-label="ID">#<?= $uid ?></td>
            <td data-label="Nama">
              <strong class="font-display tt-truncate-1" title="<?= e($u['full_name']) ?>"><?= e($u['full_name']) ?></strong>
            </td>
            <td class="small tt-muted" data-label="Email">
              <span class="tt-truncate-1" title="<?= e($u['email']) ?>"><?= e($u['email']) ?></span>
            </td>
            <td class="tt-col-nowrap" data-label="Peran">
              <span class="badge-tag <?= $u['role'] === 'admin' ? 'badge-lost' : 'badge-found' ?>">
                <?= strtoupper((string)$u['role']) ?>
              </span>
            </td>
            <td class="small tt-muted font-mono tt-col-nowrap" data-label="Kontak"><?= e($u['phone'] ?: '-') ?></td>
            <td class="tt-col-nowrap" data-label="Status">
              <span class="status-chip <?= $isActive ? 'chip-published' : 'chip-rejected' ?>">
                <?= $isActive ? 'AKTIF' : 'NONAKTIF' ?>
              </span>
            </td>
            <td class="small tt-muted font-mono tt-col-nowrap" data-label="Bergabung"><?= format_date($u['created_at']) ?></td>
            <td class="text-end tt-col-action" data-label="Aksi">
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

<?php require dirname(__DIR__) . '/components/pagination.php'; ?>
