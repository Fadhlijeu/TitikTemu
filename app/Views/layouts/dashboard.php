<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Dashboard Mahasiswa — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
  <?php require dirname(__DIR__) . '/components/navbar.php'; ?>

  <main class="site-main">
    <div class="container">
      <div style="padding-top: 1.5rem;">
        <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      </div>

      <div class="dashboard-layout">
        <!-- Sidebar Navigation -->
        <aside class="dashboard-sidebar">
          <div style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--tt-border-subtle);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: var(--tt-muted); font-weight: 700; letter-spacing: 0.05em;">Akun Mahasiswa</div>
            <div style="font-weight: 700; font-size: 1.05rem; color: var(--tt-ink);"><?= e(\App\Core\Session::get('user_name')) ?></div>
            <div style="font-size: 0.8rem; color: var(--tt-muted);"><?= e(\App\Core\Session::get('user_email')) ?></div>
          </div>

          <ul class="sidebar-menu">
            <li class="sidebar-item">
              <a href="<?= url('/dashboard.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'dashboard') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Dashboard
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/report-create.php?type=lost') ?>" class="sidebar-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                Lapor Barang Hilang
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/report-create.php?type=found') ?>" class="sidebar-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                Lapor Barang Temuan
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/claims.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'claims') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Klaim Saya
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/profile.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'profile') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Profil Akun
              </a>
            </li>
            <li class="sidebar-item" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--tt-border-subtle);">
              <a href="<?= url('/logout.php') ?>" class="sidebar-link" style="color: #c5221f;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Keluar
              </a>
            </li>
          </ul>
        </aside>

        <!-- Main Workspace -->
        <section class="dashboard-content">
          <?= $content ?>
        </section>
      </div>
    </div>
  </main>

  <?php require dirname(__DIR__) . '/components/footer.php'; ?>
  <script type="module" src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
