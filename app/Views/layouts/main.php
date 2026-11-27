<!DOCTYPE html>
<?php $isHome = (basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') === 'index.php'); ?>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'TitikTemu — Sistem Informasi Lost & Found Kampus') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') . '?v=' . (@filemtime(dirname(__DIR__, 3) . '/public/assets/css/main.css') ?: '1') ?>">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

  <?php require dirname(__DIR__) . '/components/navbar.php'; ?>

  <?php if ($isHome): ?>
    <main id="main-content" tabindex="-1">
      <?= $content ?>
    </main>
  <?php elseif (!empty($useMapWorkspace)): ?>
    <main class="map-workspace-main" id="main-content" tabindex="-1">
      <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      <?= $content ?>
    </main>
  <?php else: ?>
    <main class="app-container" id="main-content" tabindex="-1">
      <?php require dirname(__DIR__) . '/components/alert.php'; ?>
      <?= $content ?>
    </main>
  <?php endif; ?>

  <dialog id="tt-confirm-dialog" class="tt-dialog" aria-labelledby="tt-confirm-title">
    <div class="tt-dialog-body">
      <h2 id="tt-confirm-title" class="h5 fw-bold font-display mb-2" data-confirm-heading>Konfirmasi Tindakan</h2>
      <p class="tt-muted small mb-0" data-confirm-message>Lanjutkan tindakan ini?</p>
    </div>
    <div class="tt-dialog-footer">
      <button type="button" class="btn-tt btn-tt-secondary btn-tt-sm" data-confirm-cancel>Batal</button>
      <button type="button" class="btn-tt btn-tt-primary btn-tt-sm" data-confirm-submit>Ya, Lanjutkan</button>
    </div>
  </dialog>

  <?php require dirname(__DIR__) . '/components/footer.php'; ?>

  <script src="<?= asset('js/main.js') . '?v=' . (@filemtime(dirname(__DIR__, 3) . '/public/assets/js/main.js') ?: '1') ?>"></script>
  <?php if (!empty($includeCampusMapAssets)): ?>
    <script src="<?= asset('vendor/three/three.min.js') ?>"></script>
    <script src="<?= asset('vendor/three/OrbitControls.js') ?>"></script>
    <script src="<?= asset('js/campus-map.js') . '?v=' . (@filemtime(dirname(__DIR__, 3) . '/public/assets/js/campus-map.js') ?: '1') ?>"></script>
  <?php endif; ?>
</body>
</html>
