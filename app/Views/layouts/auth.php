<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Autentikasi — TitikTemu') ?></title>
  <link rel="stylesheet" href="<?= asset('vendor/coreui/css/coreui.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body class="bg-body-tertiary min-vh-100 d-flex align-items-center justify-content-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card p-4 shadow-sm border">
          <div class="card-body">
            <div class="text-center mb-4">
              <a href="<?= url('/') ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none text-dark fw-bold fs-3 mb-1">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--tt-primary)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span>TitikTemu</span>
              </a>
              <div class="text-secondary small"><?= e($pageTitle ?? 'Sistem Informasi Lost & Found Kampus') ?></div>
            </div>

            <?php require dirname(__DIR__) . '/components/alert.php'; ?>
            <?= $content ?>
          </div>
        </div>
        <div class="text-center mt-3 small text-secondary">
          <a href="<?= url('/') ?>" class="text-decoration-none text-secondary">&larr; Kembali ke Beranda TitikTemu</a>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= asset('vendor/coreui/js/coreui.bundle.min.js') ?>"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
