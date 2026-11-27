<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'TitikTemu — Sistem Informasi Lost & Found') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

  <?php require dirname(__DIR__) . '/components/navbar.php'; ?>

  <main class="app-container" id="main-content" tabindex="-1">
    <?php require dirname(__DIR__) . '/components/alert.php'; ?>
    <?= $content ?>
  </main>

  <?php require dirname(__DIR__) . '/components/footer.php'; ?>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
