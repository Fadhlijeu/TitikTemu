<header class="site-header">
  <div class="container header-inner">
    <a href="<?= url('/') ?>" class="brand-logo">
      TitikTemu
      <span class="brand-badge">Kampus</span>
    </a>

    <nav>
      <ul class="nav-links">
        <li><a href="<?= url('/') ?>" class="nav-link">Beranda</a></li>
        <li><a href="<?= url('/browse.php') ?>" class="nav-link">Katalog Barang</a></li>
        <li><a href="<?= url('/browse.php?type=lost') ?>" class="nav-link">Barang Hilang</a></li>
        <li><a href="<?= url('/browse.php?type=found') ?>" class="nav-link">Barang Temuan</a></li>
      </ul>
    </nav>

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
    </div>
  </div>
</header>
