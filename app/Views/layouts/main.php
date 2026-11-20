<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'TitikTemu — Sistem Informasi Barang Hilang & Temuan Kampus') ?></title>
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
  <?php require dirname(__DIR__) . '/components/navbar.php'; ?>

  <main class="site-main">
    <div class="container" style="padding-top: 1.5rem; padding-bottom: 2.5rem;">
      <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      <?= $content ?>
    </div>
  </main>

  <?php require dirname(__DIR__) . '/components/footer.php'; ?>

  <script type="module" src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
