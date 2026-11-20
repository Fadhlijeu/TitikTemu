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
  <?php require dirname(__DIR__) . '/components/sidebar.php'; ?>

  <div class="wrapper d-flex flex-column min-vh-100 bg-body-tertiary">
    <?php require dirname(__DIR__) . '/components/topbar.php'; ?>

    <main class="body flex-grow-1 px-3 px-lg-4 mb-4">
      <div class="container-fluid">
        <?php require dirname(__DIR__) . '/components/alert.php'; ?>
        <?= $content ?>
      </div>
    </main>

    <?php require dirname(__DIR__) . '/components/footer.php'; ?>
  </div>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
