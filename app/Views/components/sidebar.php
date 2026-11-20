<?php
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
$user = \App\Core\Auth::user();
$role = \App\Core\Auth::role();
$isLoggedIn = \App\Core\Auth::check();
$isAdmin = ($role === 'admin');
?>
<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
  <div class="sidebar-header border-bottom px-3 py-3 d-flex align-items-center justify-content-between">
    <a href="<?= $isAdmin ? url('/admin/index.php') : url('/') ?>" class="sidebar-brand-name">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
        <circle cx="12" cy="12" r="10"></circle>
        <circle cx="12" cy="12" r="3"></circle>
      </svg>
      <span>TitikTemu</span>
      <?php if ($isAdmin): ?>
        <span class="badge bg-danger ms-1" style="font-size: 0.65rem;">ADMIN</span>
      <?php endif; ?>
    </a>
    <button class="btn-close btn-close-white d-lg-none" type="button" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
  </div>

  <ul class="sidebar-nav" data-coreui="navigation">
    <?php if ($isAdmin): ?>
      <!-- ADMINISTRATOR NAVIGATION -->
      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Pengendalian</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/index.php') !== false || $currentUri === '/admin/' ? 'active' : '' ?>" href="<?= url('/admin/index.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          Pusat Kontrol
        </a>
      </li>

      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Operasional</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/reports.php') !== false ? 'active' : '' ?>" href="<?= url('/admin/reports.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
          Seluruh Laporan
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/claims.php') !== false || strpos($currentUri, '/admin/claim-review.php') !== false ? 'active' : '' ?>" href="<?= url('/admin/claims.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          Verifikasi Klaim
        </a>
      </li>

      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Data Master</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/categories.php') !== false ? 'active' : '' ?>" href="<?= url('/admin/categories.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
          Kategori Barang
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/locations.php') !== false ? 'active' : '' ?>" href="<?= url('/admin/locations.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          Lokasi Kampus
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/users.php') !== false ? 'active' : '' ?>" href="<?= url('/admin/users.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
          Pengguna Sistem
        </a>
      </li>

      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Audit & Navigasi</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/admin/activity.php') !== false ? 'active' : '' ?>" href="<?= url('/admin/activity.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          Riwayat Aktivitas
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="<?= url('/') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          Pratinjau Publik
        </a>
      </li>
      <li class="nav-item mt-2">
        <a class="nav-link text-danger" href="<?= url('/logout.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
          Keluar (Logout)
        </a>
      </li>

    <?php elseif ($isLoggedIn): ?>
      <!-- REGISTERED STUDENT / USER NAVIGATION -->
      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Workspace Utama</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/dashboard.php') !== false ? 'active' : '' ?>" href="<?= url('/dashboard.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          Dashboard Saya
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/browse.php') !== false ? 'active' : '' ?>" href="<?= url('/browse.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          Jelajah Katalog
        </a>
      </li>

      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Pelaporan Cepat</li>
      <li class="nav-item">
        <a class="nav-link text-warning fw-semibold" href="<?= url('/report-create.php?type=lost') ?>">
          <svg class="nav-icon text-warning" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
          + Lapor Barang Hilang
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-info fw-semibold" href="<?= url('/report-create.php?type=found') ?>">
          <svg class="nav-icon text-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
          + Lapor Barang Temuan
        </a>
      </li>

      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Aktivitas Saya</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/claims.php') !== false ? 'active' : '' ?>" href="<?= url('/claims.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          Riwayat Klaim Saya
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/profile.php') !== false ? 'active' : '' ?>" href="<?= url('/profile.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          Profil Pengguna
        </a>
      </li>
      <li class="nav-item mt-2">
        <a class="nav-link text-danger" href="<?= url('/logout.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
          Keluar (Logout)
        </a>
      </li>

    <?php else: ?>
      <!-- PUBLIC VISITOR NAVIGATION -->
      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Menu Utama</li>
      <li class="nav-item">
        <a class="nav-link <?= $currentUri === '/' || $currentUri === '/index.php' ? 'active' : '' ?>" href="<?= url('/') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          Overview
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/browse.php') !== false && empty($_GET['type']) ? 'active' : '' ?>" href="<?= url('/browse.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          Jelajah Barang
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= isset($_GET['type']) && $_GET['type'] === 'lost' ? 'active' : '' ?>" href="<?= url('/browse.php?type=lost') ?>">
          <svg class="nav-icon text-warning" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          Barang Hilang
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= isset($_GET['type']) && $_GET['type'] === 'found' ? 'active' : '' ?>" href="<?= url('/browse.php?type=found') ?>">
          <svg class="nav-icon text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          Barang Temuan
        </a>
      </li>

      <li class="nav-title text-uppercase font-monospace" style="font-size: 0.72rem; padding: 0.75rem 1rem 0.25rem;">Akun Sivitas</li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/login.php') !== false ? 'active' : '' ?>" href="<?= url('/login.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
          Masuk Akun
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= strpos($currentUri, '/register.php') !== false ? 'active' : '' ?>" href="<?= url('/register.php') ?>">
          <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
          Daftar Mahasiswa
        </a>
      </li>
    <?php endif; ?>
  </ul>
</div>
