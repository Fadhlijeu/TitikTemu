<?php
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
$user = \App\Core\Auth::user();
$isLoggedIn = \App\Core\Auth::check();
$isAdmin = ($user['role'] ?? '') === 'admin';
$query = isset($_GET['q']) ? e($_GET['q']) : '';
?>
<nav class="app-navbar">
  <div class="app-navbar-inner">
    <!-- Brand -->
    <a href="<?= url('/') ?>" class="brand-badge">
      <span class="brand-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="m4.93 4.93 4.24 4.24"></path>
          <path d="m14.83 9.17 4.24-4.24"></path>
          <path d="m14.83 14.83 4.24 4.24"></path>
          <path d="m9.17 14.83-4.24 4.24"></path>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
      </span>
      <span>TitikTemu</span>
      <span class="brand-campus-pill d-none d-sm-inline-block">KAMPUS</span>
    </a>

    <!-- Center Nav Pills (Desktop) -->
    <div class="nav-pill-group d-none d-lg-flex">
      <a href="<?= url('/') ?>" class="nav-pill-link <?= ($currentUri === '/' || $currentUri === '/index.php') ? 'active' : '' ?>">
        Overview
      </a>
      <a href="<?= url('/browse.php') ?>" class="nav-pill-link <?= strpos($currentUri, '/browse.php') !== false ? 'active' : '' ?>">
        Katalog Barang
      </a>
      <a href="<?= url('/report-create.php?type=lost') ?>" class="nav-pill-link <?= strpos($currentUri, 'type=lost') !== false ? 'active' : '' ?>" style="color: var(--tt-lost-text);">
        + Lapor Hilang
      </a>
      <a href="<?= url('/report-create.php?type=found') ?>" class="nav-pill-link <?= strpos($currentUri, 'type=found') !== false ? 'active' : '' ?>" style="color: var(--tt-found-text);">
        + Lapor Temuan
      </a>
      <?php if ($isLoggedIn && !$isAdmin): ?>
        <a href="<?= url('/dashboard.php') ?>" class="nav-pill-link <?= strpos($currentUri, '/dashboard.php') !== false ? 'active' : '' ?>">
          Dashboard Saya
        </a>
      <?php endif; ?>
    </div>

    <!-- Right Actions -->
    <div class="d-flex align-items-center gap-2">
      <!-- Search Trigger -->
      <form action="<?= url('/browse.php') ?>" method="GET" class="d-none d-md-flex align-items-center position-relative">
        <input type="text" name="q" value="<?= $query ?>" placeholder="Cari barang / ref..." class="form-control-modern form-control-sm pe-4 py-1" style="width: 200px; font-size: 0.8rem; border-radius: 50rem;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="position-absolute end-0 me-3 text-muted pointer-events-none">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </form>

      <?php if ($isLoggedIn): ?>
        <?php if ($isAdmin): ?>
          <a href="<?= url('/admin/index.php') ?>" class="btn-tactile btn-tactile-sm btn-tactile-primary d-none d-sm-inline-flex" style="background: #112019;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Panel Admin
          </a>
        <?php endif; ?>

        <div class="dropdown">
          <button class="btn btn-sm btn-tactile-secondary rounded-pill py-1 px-2 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
            <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 26px; height: 26px; font-size: 0.75rem; background: var(--tt-forest);">
              <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
            </span>
            <span class="d-none d-sm-inline font-display fw-semibold text-dark" style="font-size: 0.84rem; max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
              <?= e($user['full_name']) ?>
            </span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size: 0.86rem; border-radius: 12px; margin-top: 0.5rem; border: 1px solid var(--tt-border) !important;">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-bold text-dark font-display"><?= e($user['full_name']) ?></div>
              <div class="text-muted small"><?= e($user['email']) ?></div>
              <span class="badge bg-light text-dark border mt-1 font-mono" style="font-size: 0.68rem;"><?= strtoupper($user['role']) ?></span>
            </li>
            <?php if ($isAdmin): ?>
              <li><a class="dropdown-item py-2" href="<?= url('/admin/index.php') ?>">Pusat Kontrol Administrator</a></li>
              <li><a class="dropdown-item py-2" href="<?= url('/admin/reports.php') ?>">Moderasi Seluruh Laporan</a></li>
            <?php else: ?>
              <li><a class="dropdown-item py-2" href="<?= url('/dashboard.php') ?>">Dashboard Mahasiswa</a></li>
              <li><a class="dropdown-item py-2" href="<?= url('/claims.php') ?>">Riwayat Klaim Saya</a></li>
              <li><a class="dropdown-item py-2" href="<?= url('/profile.php') ?>">Pengaturan Profil</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item py-2 text-danger" href="<?= url('/logout.php') ?>">Keluar (Logout)</a></li>
          </ul>
        </div>
      <?php else: ?>
        <a href="<?= url('/login.php') ?>" class="btn-tactile btn-tactile-sm btn-tactile-secondary">Masuk</a>
        <a href="<?= url('/register.php') ?>" class="btn-tactile btn-tactile-sm btn-tactile-primary d-none d-sm-inline-flex">Daftar Mahasiswa</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
