<section class="error-page" aria-label="Halaman tidak ditemukan">
  <div class="error-code font-display mb-2">404</div>
  <h1 class="h3 fw-bold font-display mb-2">Halaman Tidak Ditemukan</h1>
  <p class="tt-muted tt-prose mx-auto mb-4">
    <?= e($message ?? 'Laporan barang atau halaman yang Anda tuju tidak tersedia, masih menunggu moderasi, atau telah dihapus.') ?>
  </p>

  <div class="d-flex justify-content-center gap-2 flex-wrap">
    <a href="<?= url('/') ?>" class="btn-tt btn-tt-primary">&larr; Kembali ke Beranda</a>
    <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary">Jelajahi Katalog Barang</a>
  </div>
</section>
