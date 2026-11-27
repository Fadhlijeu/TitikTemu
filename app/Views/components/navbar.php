<?php
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
$authClass = auth();
$isLoggedIn = $authClass::check();
$user = $isLoggedIn ? $authClass::user() : null;
$isAdmin = ($user['role'] ?? '') === 'admin';
$query = isset($_GET['q']) ? e($_GET['q']) : '';

$unreadNotifications = 0;
if ($isLoggedIn && !empty($user['id']) && class_exists(\App\Models\Notification::class) && method_exists(\App\Models\Notification::class, 'unreadCount')) {
    try {
        $unreadNotifications = (int)\App\Models\Notification::unreadCount((int)$user['id']);
    } catch (\Throwable $e) {
        $unreadNotifications = 0;
    }
}
?>
<nav class="app-navbar" aria-label="Navigasi utama">
  <div class="app-navbar-inner">
    <a href="<?= url('/') ?>" class="brand-badge">
      <span class="brand-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

    <div class="nav-pill-group d-none d-lg-flex">
      <a href="<?= url('/') ?>" class="nav-pill-link <?= ($currentUri === '/' || $currentUri === '/index.php') ? 'active' : '' ?>">
        Overview
      </a>
      <a href="<?= url('/browse.php') ?>" class="nav-pill-link <?= strpos($currentUri, '/browse.php') !== false ? 'active' : '' ?>">
        Katalog Barang
      </a>
      <a href="<?= url('/report-create.php?type=lost') ?>" class="nav-pill-link nav-pill-link--lost <?= strpos($currentUri, 'type=lost') !== false ? 'active' : '' ?>">
        + Lapor Hilang
      </a>
      <a href="<?= url('/report-create.php?type=found') ?>" class="nav-pill-link nav-pill-link--found <?= strpos($currentUri, 'type=found') !== false ? 'active' : '' ?>">
        + Lapor Temuan
      </a>
      <?php if ($isLoggedIn && !$isAdmin): ?>
        <a href="<?= url('/dashboard.php') ?>" class="nav-pill-link <?= strpos($currentUri, '/dashboard.php') !== false ? 'active' : '' ?>">
          Dashboard Saya
          <?php if ($unreadNotifications > 0): ?>
            <span class="nav-notif-badge" aria-label="<?= $unreadNotifications ?> notifikasi belum dibaca"><?= $unreadNotifications ?></span>
          <?php endif; ?>
        </a>
      <?php endif; ?>
    </div>

    <div class="nav-actions">
      <form action="<?= url('/browse.php') ?>" method="GET" class="d-none d-md-flex nav-search-form" role="search">
        <input type="text" name="q" value="<?= $query ?>" placeholder="Cari barang / ref..." aria-label="Cari barang atau kode referensi" class="form-control-modern nav-search-input">
        <span class="nav-search-icon" aria-hidden="true">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </span>
      </form>

      <?php if ($isLoggedIn && $user): ?>
        <?php if ($isAdmin): ?>
          <a href="<?= url('/admin/index.php') ?>" class="btn-tt btn-tt-sm nav-admin-btn d-none d-sm-inline-flex">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            Panel Admin
          </a>
        <?php endif; ?>

        <div class="dropdown">
          <button
            class="nav-user-btn dropdown-toggle"
            type="button"
            data-coreui-toggle="dropdown"
            data-coreui-display="static"
            aria-expanded="false"
            aria-label="Menu pengguna <?= e($user['full_name']) ?>"
          >
            <?php
            $avatarSource = trim((string)($user['full_name'] ?? ''));
            if ($avatarSource === '') {
                $avatarSource = 'U';
            }
            $avatarInitial = function_exists('mb_substr')
                ? mb_substr($avatarSource, 0, 1, 'UTF-8')
                : substr($avatarSource, 0, 1);
            $avatarInitial = function_exists('mb_strtoupper')
                ? mb_strtoupper($avatarInitial, 'UTF-8')
                : strtoupper($avatarInitial);
            ?>
            <span class="nav-avatar" aria-hidden="true">
              <?= e($avatarInitial) ?>
            </span>
            <span class="d-none d-sm-inline nav-user-name">
              <?= e($user['full_name']) ?>
            </span>
            <?php if ($unreadNotifications > 0): ?>
              <span class="nav-notif-badge" aria-label="<?= $unreadNotifications ?> notifikasi baru"><?= $unreadNotifications ?></span>
            <?php endif; ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end nav-dropdown-menu">
            <li class="nav-dropdown-header">
              <div class="nav-dropdown-fullname"><?= e($user['full_name']) ?></div>
              <div class="nav-dropdown-email"><?= e($user['email']) ?></div>
              <span class="nav-role-badge"><?= strtoupper((string)($user['role'] ?? 'student')) ?></span>
            </li>
            <?php if ($isAdmin): ?>
              <li><a class="dropdown-item py-2" href="<?= url('/admin/index.php') ?>">Pusat Kontrol Administrator</a></li>
              <li><a class="dropdown-item py-2" href="<?= url('/admin/reports.php') ?>">Moderasi Seluruh Laporan</a></li>
            <?php else: ?>
              <li>
                <a class="dropdown-item py-2 d-flex align-items-center justify-content-between" href="<?= url('/dashboard.php') ?>">
                  <span>Dashboard Mahasiswa</span>
                  <?php if ($unreadNotifications > 0): ?>
                    <span class="nav-notif-badge"><?= $unreadNotifications ?></span>
                  <?php endif; ?>
                </a>
              </li>
              <li><a class="dropdown-item py-2" href="<?= url('/claims.php') ?>">Riwayat Klaim Saya</a></li>
              <li><a class="dropdown-item py-2" href="<?= url('/profile.php') ?>">Pengaturan Profil</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
              <form action="<?= url('/logout.php') ?>" method="POST" class="tt-logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="dropdown-item py-2 tt-dropdown-danger">Keluar (Logout)</button>
              </form>
            </li>
          </ul>
        </div>
      <?php else: ?>
        <a href="<?= url('/login.php') ?>" class="btn-tt btn-tt-sm btn-tt-secondary d-none d-sm-inline-flex">Masuk</a>
        <a href="<?= url('/register.php') ?>" class="btn-tt btn-tt-sm btn-tt-primary d-none d-sm-inline-flex">Daftar Mahasiswa</a>
      <?php endif; ?>

      <button
        type="button"
        class="nav-drawer-toggle d-lg-none"
        data-drawer-open="public-nav-drawer"
        aria-controls="public-nav-drawer"
        aria-expanded="false"
        aria-label="Buka menu navigasi"
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>
</nav>

<div class="tt-drawer-backdrop d-lg-none" data-drawer-close="public-nav-drawer" hidden></div>

<aside
  id="public-nav-drawer"
  class="tt-drawer tt-drawer--right d-lg-none"
  data-drawer="public-nav-drawer"
  aria-hidden="true"
  aria-label="Navigasi Utama"
  hidden
>
  <div class="tt-drawer-header">
    <a href="<?= url('/') ?>" class="brand-badge">
      <span class="brand-icon brand-icon--sm">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
          <circle cx="12" cy="12" r="10"></circle>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
      </span>
      <span>TitikTemu</span>
    </a>
    <button
      type="button"
      class="tt-drawer-close"
      data-drawer-close="public-nav-drawer"
      aria-label="Tutup menu navigasi"
    >
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
  </div>

  <div class="tt-drawer-body">
    <form action="<?= url('/browse.php') ?>" method="GET" class="tt-drawer-search" role="search">
      <input type="text" name="q" value="<?= $query ?>" placeholder="Cari barang / kode ref..." aria-label="Cari barang" class="form-control-modern">
      <button type="submit" class="btn-tt btn-tt-primary btn-tt-sm">Cari</button>
    </form>

    <div class="tt-drawer-nav">
      <div class="tt-drawer-section-title">Jelajah &amp; Pelaporan</div>
      <a href="<?= url('/') ?>" class="tt-drawer-link <?= ($currentUri === '/' || $currentUri === '/index.php') ? 'active' : '' ?>">
        <span>Overview</span>
      </a>
      <a href="<?= url('/browse.php') ?>" class="tt-drawer-link <?= strpos($currentUri, '/browse.php') !== false ? 'active' : '' ?>">
        <span>Katalog Barang</span>
      </a>
      <a href="<?= url('/report-create.php?type=lost') ?>" class="tt-drawer-link tt-drawer-link--lost <?= strpos($currentUri, 'type=lost') !== false ? 'active' : '' ?>">
        <span>+ Lapor Hilang</span>
      </a>
      <a href="<?= url('/report-create.php?type=found') ?>" class="tt-drawer-link tt-drawer-link--found <?= strpos($currentUri, 'type=found') !== false ? 'active' : '' ?>">
        <span>+ Lapor Temuan</span>
      </a>
    </div>

    <?php if ($isLoggedIn && $user): ?>
      <div class="tt-drawer-user">
        <div class="nav-dropdown-fullname"><?= e($user['full_name']) ?></div>
        <div class="nav-dropdown-email"><?= e($user['email']) ?></div>
        <span class="nav-role-badge"><?= strtoupper((string)($user['role'] ?? 'student')) ?></span>
      </div>

      <div class="tt-drawer-nav">
        <div class="tt-drawer-section-title">Akun Saya</div>
        <?php if ($isAdmin): ?>
          <a href="<?= url('/admin/index.php') ?>" class="tt-drawer-link <?= strpos($currentUri, '/admin/index.php') !== false ? 'active' : '' ?>">
            <span>Pusat Kontrol Administrator</span>
          </a>
          <a href="<?= url('/admin/reports.php') ?>" class="tt-drawer-link <?= strpos($currentUri, '/admin/reports.php') !== false ? 'active' : '' ?>">
            <span>Moderasi Seluruh Laporan</span>
          </a>
        <?php else: ?>
          <a href="<?= url('/dashboard.php') ?>" class="tt-drawer-link <?= strpos($currentUri, '/dashboard.php') !== false ? 'active' : '' ?>">
            <span>Dashboard Saya</span>
            <?php if ($unreadNotifications > 0): ?>
              <span class="nav-notif-badge"><?= $unreadNotifications ?></span>
            <?php endif; ?>
          </a>
          <a href="<?= url('/claims.php') ?>" class="tt-drawer-link <?= strpos($currentUri, '/claims.php') !== false ? 'active' : '' ?>">
            <span>Riwayat Klaim Saya</span>
          </a>
          <a href="<?= url('/profile.php') ?>" class="tt-drawer-link <?= strpos($currentUri, '/profile.php') !== false ? 'active' : '' ?>">
            <span>Pengaturan Profil</span>
          </a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="tt-drawer-footer">
    <?php if ($isLoggedIn && $user): ?>
      <form action="<?= url('/logout.php') ?>" method="POST" class="tt-logout-form">
        <?= csrf_field() ?>
        <button type="submit" class="btn-tt btn-tt-danger w-100">Keluar (Logout)</button>
      </form>
    <?php else: ?>
      <a href="<?= url('/login.php') ?>" class="btn-tt btn-tt-secondary w-100">Masuk</a>
      <a href="<?= url('/register.php') ?>" class="btn-tt btn-tt-primary w-100">Daftar Mahasiswa</a>
    <?php endif; ?>
  </div>
</aside>
