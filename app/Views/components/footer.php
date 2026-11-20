<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <h4>TitikTemu</h4>
        <p style="font-size: 0.88rem; color: var(--color-ink-light); margin-bottom: 1rem;">
          Platform pusat arsip pelaporan, pencarian, dan rekonsiliasi barang hilang serta barang temuan di lingkungan civitas akademika kampus.
        </p>
        <div style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--color-muted);">
          STATUS: PRODUCTION-READY (LOCAL ACADEMIC INSTANCE)
        </div>
      </div>

      <div class="footer-links">
        <h5>Katalog & Laporan</h5>
        <ul>
          <li><a href="<?= url('/browse.php') ?>">Semua Laporan</a></li>
          <li><a href="<?= url('/browse.php?type=lost') ?>">Daftar Barang Hilang</a></li>
          <li><a href="<?= url('/browse.php?type=found') ?>">Daftar Barang Temuan</a></li>
          <li><a href="<?= url('/report-create.php') ?>">Buat Laporan Baru</a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h5>Akun Mahasiswa</h5>
        <ul>
          <li><a href="<?= url('/login.php') ?>">Masuk Akun</a></li>
          <li><a href="<?= url('/register.php') ?>">Registrasi Mahasiswa</a></li>
          <li><a href="<?= url('/dashboard.php') ?>">Dashboard Pengguna</a></li>
          <li><a href="<?= url('/claims.php') ?>">Status Pengajuan Klaim</a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h5>Keamanan & Verifikasi</h5>
        <p style="font-size: 0.82rem; margin-bottom: 0.75rem;">
          Pengambilan barang temuan wajib menyertakan bukti kepemilikan sah dan diverifikasi langsung oleh Administrator kampus.
        </p>
        <span class="status-badge badge-published">Sistem Terverifikasi</span>
      </div>
    </div>

    <div class="footer-bottom">
      <div>
        &copy; <?= date('Y') ?> <strong>TitikTemu</strong>. Proyek Mandiri Pemrograman Berbasis Web.
      </div>
      <div style="display: flex; gap: 1rem;">
        <span style="font-family: var(--font-mono); font-size: 0.8rem;">PHP 8.x &bull; MySQL 3NF &bull; Vanilla JS</span>
      </div>
    </div>
  </div>
</footer>
