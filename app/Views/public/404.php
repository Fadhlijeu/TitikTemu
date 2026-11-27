<div class="error-page">
  <div class="error-code">404</div>
  <h1 class="error-title">Halaman Tidak Ditemukan</h1>
  <p class="error-desc">
    <?= e($message ?? 'Laporan atau halaman yang Anda tuju tidak tersedia, masih menunggu moderasi, atau telah dihapus.') ?>
  </p>
  <div class="d-flex justify-content-center gap-2 flex-wrap">
    <a href="<?= url('/') ?>" class="btn-tt btn-tt-primary">&larr; Kembali ke Beranda TitikTemu</a>
    <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary">Jelajahi Katalog Barang</a>
  </div>
</div>
