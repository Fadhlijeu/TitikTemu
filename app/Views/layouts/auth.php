<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Autentikasi — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body style="background: var(--tt-bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
  <div style="width: 100%; max-width: 440px;">
    <div class="text-center mb-4">
      <a href="<?= url('/') ?>" class="brand-badge" style="font-size: 1.45rem;">
        <span class="brand-icon" style="width: 38px; height: 38px; border-radius: 10px;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="12" cy="12" r="10"></circle>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </span>
        <span>TitikTemu</span>
      </a>
      <p class="text-muted small mt-2 mb-0">Platform Rekonsiliasi &amp; Lost and Found Kampus</p>
    </div>

    <div class="surface-card p-4 p-sm-5" style="box-shadow: var(--tt-shadow-card);">
      <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      <?= $content ?>
    </div>

    <div class="text-center mt-3 small text-muted">
      <a href="<?= url('/') ?>" class="text-muted text-decoration-none">&larr; Kembali ke Portal Publik</a>
    </div>
  </div>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
