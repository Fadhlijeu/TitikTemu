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
  <div class="admin-layout">
    <?php require dirname(__DIR__) . '/components/sidebar.php'; ?>

    <div class="admin-content-area">
      <header class="admin-topbar">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-danger rounded-pill px-2 py-1 font-mono" style="font-size: 0.7rem;">WORKSPACE ADMIN</span>
          <span class="text-muted small">&bull;</span>
          <span class="fw-bold font-display text-dark"><?= e($pageTitle ?? 'Pusat Kontrol') ?></span>
        </div>

        <div class="d-flex align-items-center gap-3">
          <a href="<?= url('/') ?>" class="btn-tactile btn-tactile-sm btn-tactile-secondary" target="_blank">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            Buka Portal Publik &nearr;
          </a>
          <span class="text-muted small">|</span>
          <span class="small text-muted font-display"><?= e(\App\Core\Auth::user()['full_name'] ?? 'Admin') ?></span>
        </div>
      </header>

      <div class="admin-body">
        <?php require dirname(__DIR__) . '/components/alert.php'; ?>
        <?= $content ?>
      </div>
    </div>
  </div>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
