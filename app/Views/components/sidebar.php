<?php
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
?>
<aside class="admin-sidebar" id="sidebar" data-drawer="admin-sidebar-drawer" aria-label="Navigasi Administrator">
  <div class="admin-sidebar-header">
    <a href="<?= url('/admin/index.php') ?>" class="admin-sidebar-brand">
      <span class="nav-brand-badge">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
          <circle cx="12" cy="12" r="10"></circle>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
      </span>
      <span>titiktemu</span>
    </a>

    <div class="d-flex align-items-center gap-2">
      <span class="admin-sidebar-badge">ADMIN</span>
      <button
        type="button"
        class="admin-sidebar-close d-lg-none"
        data-drawer-close="admin-sidebar-drawer"
        aria-label="Tutup menu navigasi administrator"
      >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>

  <nav class="d-flex flex-column gap-1">
    <div class="admin-nav-section-title">Operasional Utama</div>
    <a href="<?= url('/admin/index.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/index.php') !== false || $currentUri === '/admin/' ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
      <span>Pusat Kontrol</span>
    </a>
    <a href="<?= url('/admin/reports.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/reports.php') !== false || strpos($currentUri, '/admin/report-detail.php') !== false ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
      <span>Seluruh Laporan</span>
    </a>
    <a href="<?= url('/admin/claims.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/claims.php') !== false || strpos($currentUri, '/admin/claim-review.php') !== false ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
      <span>Verifikasi Klaim</span>
    </a>

    <div class="admin-nav-section-title mt-3">Master Data</div>
    <a href="<?= url('/admin/categories.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/categories.php') !== false ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
      <span>Kategori Barang</span>
    </a>
    <a href="<?= url('/admin/locations.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/locations.php') !== false ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
      <span>Lokasi Kampus</span>
    </a>
    <a href="<?= url('/admin/users.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/users.php') !== false ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <span>Pengguna Sistem</span>
    </a>

    <div class="admin-nav-section-title mt-3">Audit Trail</div>
    <a href="<?= url('/admin/activity.php') ?>" class="admin-nav-link <?= strpos($currentUri, '/admin/activity.php') !== false ? 'active' : '' ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
      <span>Riwayat Status</span>
    </a>

    <div class="admin-nav-section-title mt-3">Sesi</div>
    <form action="<?= url('/logout.php') ?>" method="POST" class="tt-logout-form">
      <?= csrf_field() ?>
      <button type="submit" class="admin-nav-link admin-nav-logout">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
        <span>Keluar (Logout)</span>
      </button>
    </form>
  </nav>
</aside>
