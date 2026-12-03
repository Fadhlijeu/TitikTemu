<!DOCTYPE html>
<?php $isHome = (basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') === 'index.php'); ?>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
  <title><?= e($pageTitle ?? 'TitikTemu — Sistem Informasi Lost & Found Kampus') ?></title>
  <?php if ($isHome): ?>
    <script>
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('tt-hero-pending');
      }
    </script>
    <?php
      // Preload only above-the-fold hero images (WebP format, highest priority)
      // Handover section images are lazy-loaded, excluded from preload
      $preloadShared = [
        'images/collage/scenery-peaks.webp',
        'images/collage/scenery-clouds.webp',
        'images/collage/campus-horizon.webp',
        'images/collage/campus-ridge.webp',
        'images/collage/mist-back.webp',
        'images/collage/mist-front.webp',
        'images/cutouts/headphones.webp',
        'images/cutouts/laptop.webp',
        'images/cutouts/backpack.webp',
        'images/cutouts/iphone.webp',
        'images/cutouts/tumbler.webp',
        'images/cutouts/smartwatch.webp',
        'images/cutouts/wallet.webp',
        'images/cutouts/sunglasses.webp',
      ];
      foreach ($preloadShared as $preloadImg):
    ?>
      <link rel="preload" as="image" href="<?= asset($preloadImg) ?>" type="image/webp" fetchpriority="high">
    <?php endforeach; ?>
    <link rel="preload" as="image" href="<?= asset('images/collage/mist-upper-back.webp') ?>" type="image/webp" media="(min-width: 768px)">
    <link rel="preload" as="image" href="<?= asset('images/collage/mist-upper-front.webp') ?>" type="image/webp" media="(min-width: 768px)">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') . '?v=' . (@filemtime(dirname(__DIR__, 3) . '/public/assets/css/main.css') ?: '1') ?>">
</head>
<body>
  <?php if ($isHome): ?>
    <div id="tt-hero-curtain" class="tt-stage-curtain" aria-hidden="true"></div>
  <?php endif; ?>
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
