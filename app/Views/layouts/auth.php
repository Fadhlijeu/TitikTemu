<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Autentikasi — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
  <div class="auth-page-wrapper">
    <div class="auth-card reveal-fade-up">
      <div class="auth-header">
        <a href="<?= url('/') ?>" class="auth-logo">TitikTemu</a>
        <p style="font-size: 0.9rem; color: var(--tt-muted); margin-top: 0.25rem;">
          <?= e($pageTitle ?? 'Masuk ke Sistem Kampus') ?>
        </p>
      </div>

      <?php require dirname(__DIR__) . '/components/alert.php'; ?>

      <?= $content ?>
    </div>

    <div style="margin-top: 1.75rem; font-size: 0.85rem; color: var(--tt-muted); text-align: center;">
      <a href="<?= url('/') ?>" style="color: var(--tt-forest); font-weight: 600; text-decoration: none;">&larr; Kembali ke Beranda TitikTemu</a>
    </div>
  </div>

  <script type="module" src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
