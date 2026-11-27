<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Autentikasi — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body class="auth-shell">
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

  <main class="auth-container" id="main-content" tabindex="-1">
    <div class="auth-header">
      <a href="<?= url('/') ?>" class="brand-badge auth-brand">
        <span class="brand-icon auth-brand-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </span>
        <span>TitikTemu</span>
      </a>
      <p class="auth-tagline">Platform Rekonsiliasi &amp; Lost and Found Kampus</p>
    </div>

    <div class="surface-card auth-card">
      <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      <?= $content ?>
    </div>

    <div class="auth-footer-link">
      <a href="<?= url('/') ?>">&larr; Kembali ke Portal Publik</a>
    </div>
  </main>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
