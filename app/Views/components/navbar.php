<header class="site-header">
  <div class="container header-inner">
    <div style="display: flex; align-items: center; gap: 1rem;">
      <a href="<?= url('/') ?>" class="brand-logo">
        TitikTemu
        <span class="brand-badge">Kampus</span>
      </a>
    </div>

    <!-- Desktop Navigation Links -->
    <nav aria-label="Navigasi Utama">
      <ul class="nav-links">
        <li><a href="<?= url('/') ?>" class="nav-link">Beranda</a></li>
        <li><a href="<?= url('/browse.php') ?>" class="nav-link">Katalog Arsip</a></li>
        <li><a href="<?= url('/browse.php?type=lost') ?>" class="nav-link">Barang Hilang</a></li>
        <li><a href="<?= url('/browse.php?type=found') ?>" class="nav-link">Barang Temuan</a></li>
      </ul>
    </nav>

    <!-- Desktop Actions -->
    <div class="nav-actions">
      <?php if (\App\Core\Auth::check()): ?>
        <a href="<?= url('/report-create.php') ?>" class="btn btn-accent btn-sm">+ Lapor Barang</a>
        <?php if (\App\Core\Auth::isAdmin()): ?>
          <a href="<?= url('/admin/index.php') ?>" class="btn btn-primary btn-sm">Admin</a>
        <?php else: ?>
          <a href="<?= url('/dashboard.php') ?>" class="btn btn-secondary btn-sm">Dashboard</a>
        <?php endif; ?>
        <a href="<?= url('/logout.php') ?>" class="btn btn-ghost btn-sm" style="color: #c5221f;">Keluar</a>
      <?php else: ?>
        <a href="<?= url('/login.php') ?>" class="btn btn-ghost btn-sm">Masuk</a>
        <a href="<?= url('/register.php') ?>" class="btn btn-primary btn-sm">Daftar Akun</a>
      <?php endif; ?>

      <!-- Hamburger Button (Visible on screens < 900px) -->
      <button type="button" class="hamburger-btn" id="hamburger-toggle" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="mobile-drawer">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Drawer Backdrop -->
<div class="mobile-drawer-backdrop" id="drawer-backdrop" aria-hidden="true"></div>

<!-- Mobile Off-Canvas Drawer -->
<div class="mobile-drawer" id="mobile-drawer" role="dialog" aria-modal="true" aria-label="Menu Navigasi Mobile">
  <div class="drawer-header">
    <div class="brand-logo" style="font-size: 1.4rem;">
      TitikTemu
      <span class="brand-badge">Kampus</span>
    </div>
    <button type="button" class="drawer-close-btn" id="drawer-close" aria-label="Tutup Menu">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>

  <ul class="drawer-nav-list">
    <li><a href="<?= url('/') ?>" class="drawer-nav-link">Beranda</a></li>
    <li><a href="<?= url('/browse.php') ?>" class="drawer-nav-link">Katalog Arsip</a></li>
    <li><a href="<?= url('/browse.php?type=lost') ?>" class="drawer-nav-link">Barang Hilang</a></li>
    <li><a href="<?= url('/browse.php?type=found') ?>" class="drawer-nav-link">Barang Temuan</a></li>
    <?php if (\App\Core\Auth::check()): ?>
      <li style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid var(--tt-border-subtle);">
        <?php if (\App\Core\Auth::isAdmin()): ?>
          <a href="<?= url('/admin/index.php') ?>" class="drawer-nav-link" style="color: var(--tt-forest);">Portal Administrator</a>
        <?php else: ?>
          <a href="<?= url('/dashboard.php') ?>" class="drawer-nav-link" style="color: var(--tt-forest);">Dashboard Mahasiswa</a>
          <a href="<?= url('/claims.php') ?>" class="drawer-nav-link">Klaim Saya</a>
          <a href="<?= url('/profile.php') ?>" class="drawer-nav-link">Profil Akun</a>
        <?php endif; ?>
      </li>
    <?php endif; ?>
  </ul>

  <div class="drawer-footer">
    <?php if (\App\Core\Auth::check()): ?>
      <a href="<?= url('/report-create.php') ?>" class="btn btn-accent btn-block">+ Lapor Barang</a>
      <a href="<?= url('/logout.php') ?>" class="btn btn-secondary btn-block" style="color: #c5221f;">Keluar</a>
    <?php else: ?>
      <a href="<?= url('/login.php') ?>" class="btn btn-secondary btn-block">Masuk Akun</a>
      <a href="<?= url('/register.php') ?>" class="btn btn-primary btn-block">Daftar Akun Mahasiswa</a>
    <?php endif; ?>
  </div>
</div>
