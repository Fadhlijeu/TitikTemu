<?php
$user = \App\Core\Auth::user();
$isLoggedIn = \App\Core\Auth::check();
$isAdmin = ($user['role'] ?? '') === 'admin';
$title = $pageTitle ?? 'Dashboard';
?>
<header class="header header-sticky p-0 mb-4 bg-white border-bottom">
  <div class="container-fluid px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between">
    <!-- Left: Sidebar Toggle + Breadcrumb -->
    <div class="d-flex align-items-center gap-3">
      <button class="header-toggler border-0 bg-transparent p-1 d-flex align-items-center justify-content-center text-secondary" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" aria-label="Toggle Navigation">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb mb-0 py-1" style="font-size: 0.86rem;">
          <li class="breadcrumb-item"><a href="<?= $isAdmin ? url('/admin/index.php') : url('/') ?>" class="text-decoration-none text-secondary">TitikTemu</a></li>
          <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page"><?= e($title) ?></li>
        </ol>
      </nav>
    </div>

    <!-- Center: Search input -->
    <div class="d-none d-md-block flex-grow-1 mx-4" style="max-width: 380px;">
      <form action="<?= url('/browse.php') ?>" method="GET" class="position-relative">
        <input type="text" name="q" value="<?= isset($_GET['q']) ? e($_GET['q']) : '' ?>" class="form-control form-control-sm rounded-pill header-search-input pe-4" placeholder="Cari barang, merek, lokasi...">
        <button type="submit" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-secondary p-1 me-2" aria-label="Cari">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </button>
      </form>
    </div>

    <!-- Right: Contextual Profile / Actions -->
    <div class="d-flex align-items-center gap-2">
      <?php if ($isLoggedIn): ?>
        <div class="dropdown">
          <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2 py-1 px-2" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 24px; height: 24px; font-size: 0.75rem;">
              <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
            </span>
            <span class="d-none d-sm-inline fw-semibold text-dark" style="font-size: 0.85rem; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
              <?= e($user['full_name']) ?>
            </span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 0.88rem;">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-bold text-dark"><?= e($user['full_name']) ?></div>
              <div class="text-secondary small"><?= e($user['email']) ?></div>
              <span class="badge bg-light text-dark border mt-1" style="font-size: 0.7rem;"><?= strtoupper($user['role']) ?></span>
            </li>
            <?php if ($isAdmin): ?>
              <li><a class="dropdown-item" href="<?= url('/admin/index.php') ?>">Pusat Kontrol Admin</a></li>
              <li><a class="dropdown-item" href="<?= url('/admin/reports.php') ?>">Moderasi Laporan</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="<?= url('/dashboard.php') ?>">Dashboard Mahasiswa</a></li>
              <li><a class="dropdown-item" href="<?= url('/claims.php') ?>">Riwayat Klaim Saya</a></li>
              <li><a class="dropdown-item" href="<?= url('/profile.php') ?>">Pengaturan Profil</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= url('/logout.php') ?>">Keluar (Logout)</a></li>
          </ul>
        </div>
      <?php else: ?>
        <a href="<?= url('/login.php') ?>" class="btn btn-sm btn-outline-primary fw-semibold px-3">Masuk</a>
        <a href="<?= url('/register.php') ?>" class="btn btn-sm btn-primary fw-semibold px-3 d-none d-sm-inline-flex">Daftar Akun</a>
      <?php endif; ?>
    </div>
  </div>
</header>
