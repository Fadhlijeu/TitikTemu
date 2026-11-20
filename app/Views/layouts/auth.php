<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Autentikasi — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
  <style>
    .auth-page-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 2rem 1.5rem;
    }
    .auth-card {
      width: 100%;
      max-width: 440px;
      background-color: var(--color-surface);
      border: 1px solid var(--color-border);
      border-radius: var(--radius-lg);
      padding: 2.25rem;
      box-shadow: var(--shadow-md);
    }
    .auth-header {
      text-align: center;
      margin-bottom: 1.75rem;
    }
    .auth-logo {
      font-family: var(--font-display);
      font-size: 2.2rem;
      color: var(--color-forest);
      display: inline-block;
      margin-bottom: 0.25rem;
    }
  </style>
</head>
<body style="background-color: var(--color-paper);">
  <div class="auth-page-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <a href="<?= url('/') ?>" class="auth-logo">TitikTemu</a>
        <p style="font-size: 0.88rem; color: var(--color-muted);"><?= e($pageTitle ?? 'Masuk ke Sistem Kampus') ?></p>
      </div>

      <?php require dirname(__DIR__) . '/components/alert.php'; ?>

      <?= $content ?>
    </div>
    <div style="margin-top: 1.5rem; font-size: 0.82rem; color: var(--color-muted); text-align: center;">
      <a href="<?= url('/') ?>" style="color: var(--color-forest);">&larr; Kembali ke Beranda TitikTemu</a>
    </div>
  </div>
</body>
</html>
