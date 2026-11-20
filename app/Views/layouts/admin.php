<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Administrator — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
  <!-- Admin Top Bar -->
  <header class="site-header" style="border-bottom: 2px solid var(--tt-forest);">
    <div class="container header-inner">
      <div style="display: flex; align-items: center; gap: 1rem;">
        <a href="<?= url('/admin/index.php') ?>" class="brand-logo">
          TitikTemu
          <span class="brand-badge" style="background-color: var(--tt-coral);">Admin Portal</span>
        </a>
      </div>
      <div style="display: flex; align-items: center; gap: 0.75rem;">
        <a href="<?= url('/browse.php') ?>" target="_blank" class="btn btn-secondary btn-sm">Lihat Web Publik &nearr;</a>
        <a href="<?= url('/logout.php') ?>" class="btn btn-ghost btn-sm" style="color: #c5221f;">Keluar</a>
      </div>
    </div>
  </header>

  <main class="site-main">
    <div class="container">
      <div style="padding-top: 1.5rem;">
        <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      </div>

      <div class="dashboard-layout">
        <aside class="dashboard-sidebar">
          <div style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--tt-border-subtle);">
            <div style="font-size: 0.78rem; text-transform: uppercase; color: var(--tt-muted); font-weight: 700;">Pengelola Sistem</div>
            <div style="font-weight: 700; font-size: 1.05rem; color: var(--tt-ink);"><?= e(\App\Core\Session::get('user_name')) ?></div>
            <div style="font-size: 0.8rem; color: var(--tt-muted);"><?= e(\App\Core\Session::get('user_email')) ?></div>
          </div>

          <ul class="sidebar-menu">
            <li class="sidebar-item">
              <a href="<?= url('/admin/index.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'index') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Ringkasan Kontrol
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/admin/reports.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'reports') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Kelola Laporan
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/admin/claims.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'claims') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Verifikasi Klaim
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/admin/categories.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'categories') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
                Kategori Barang
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/admin/locations.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'locations') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                Lokasi Kampus
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/admin/users.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'users') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Pengguna
              </a>
            </li>
            <li class="sidebar-item">
              <a href="<?= url('/admin/activity.php') ?>" class="sidebar-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'activity') ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Riwayat Aktivitas
              </a>
            </li>
          </ul>
        </aside>

        <section class="dashboard-content">
          <?= $content ?>
        </section>
      </div>
    </div>
  </main>

  <script type="module" src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
