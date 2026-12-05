<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
  <title><?= e($pageTitle ?? 'Autentikasi — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') . '?v=' . (@filemtime(dirname(__DIR__, 3) . '/public/assets/css/main.css') ?: '1') ?>">
</head>
<body>
  <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

  <div class="auth-split-shell">
    <aside class="auth-collage-pane" aria-hidden="true">
      <div class="position-relative z-2">
        <a href="<?= url('/') ?>" class="nav-brand text-decoration-none">
          <span class="nav-brand-badge">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <circle cx="12" cy="12" r="10"></circle>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
          </span>
          <span class="nav-brand-name text-white">titiktemu</span>
        </a>
      </div>

      <div class="position-relative z-2 mt-auto pb-1">
        <h2 class="h2 fw-bold font-display text-white mb-2">Rekonsiliasi Barang Kampus Antar Mahasiswa.</h2>
        <p class="small text-white mb-0">Setiap ciri rahasia disimpan privat agar barang kembali ke pemilik asli lewat koordinasi dan verifikasi langsung antar mahasiswa.</p>
      </div>

      <div class="auth-collage-media" aria-hidden="true">
        <?= picture_asset('images/cutouts/headphones.png', '', 'auth-collage-cutout-a', ['decoding' => 'async']) ?>
        <?= picture_asset('images/cutouts/wallet.png', '', 'auth-collage-cutout-b', ['decoding' => 'async']) ?>
        <?= picture_asset('images/collage/campus-horizon.png', '', 'auth-collage-horizon', ['decoding' => 'async']) ?>
      </div>
    </aside>

    <main class="auth-form-pane" id="main-content" tabindex="-1">
      <div class="w-100 d-flex flex-column align-items-center">
        <div class="auth-card">
          <?php require dirname(__DIR__) . '/components/alert.php'; ?>
          <?= $content ?>
        </div>

        <div class="mt-3 small">
          <a href="<?= url('/') ?>" class="tt-link-primary">&larr; Kembali ke Portal Publik</a>
        </div>
      </div>
    </main>
  </div>

  <script src="<?= asset('js/main.js') . '?v=' . (@filemtime(dirname(__DIR__, 3) . '/public/assets/js/main.js') ?: '1') ?>"></script>
</body>
</html>
