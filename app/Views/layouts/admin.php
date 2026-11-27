<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Pusat Kontrol Administrator — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
  <div class="tt-drawer-backdrop d-lg-none" data-drawer-close="admin-sidebar-drawer" hidden></div>

  <div class="admin-layout">
    <?php require dirname(__DIR__) . '/components/sidebar.php'; ?>

    <div class="admin-content-area">
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button
            type="button"
            class="admin-drawer-toggle d-lg-none"
            data-drawer-open="admin-sidebar-drawer"
            aria-controls="sidebar"
            aria-expanded="false"
            aria-label="Buka menu navigasi administrator"
          >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <line x1="3" y1="12" x2="21" y2="12"></line>
              <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
          </button>
          <span class="admin-env-badge">WORKSPACE ADMIN</span>
          <span class="admin-topbar-sep" aria-hidden="true">&bull;</span>
          <span class="admin-topbar-title"><?= e($pageTitle ?? 'Pusat Kontrol') ?></span>
        </div>

        <div class="admin-topbar-right">
          <a href="<?= url('/') ?>" class="btn-tt btn-tt-sm btn-tt-secondary" target="_blank" rel="noopener">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            Buka Portal Publik &nearr;
          </a>
          <span class="admin-topbar-sep d-none d-sm-inline" aria-hidden="true">|</span>
          <span class="admin-topbar-user d-none d-sm-inline"><?= e(\App\Core\Auth::user()['full_name'] ?? 'Admin') ?></span>
        </div>
      </header>

      <main class="admin-body" id="main-content" tabindex="-1">
        <?php require dirname(__DIR__) . '/components/alert.php'; ?>
        <?= $content ?>
      </main>
    </div>
  </div>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
