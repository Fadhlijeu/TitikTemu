<h1 class="h4 fw-bold font-display mb-1">Masuk ke Akun</h1>
<p class="tt-muted small mb-4">Gunakan akun sivitas akademika untuk melaporkan barang atau mengajukan klaim.</p>

<form action="<?= url('/login.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label-modern" for="login-email">Email Kampus</label>
    <input
      type="email"
      id="login-email"
      name="email"
      value="<?= e(old('email')) ?>"
      placeholder="nama@kampus.ac.id"
      class="form-control-modern"
      autocomplete="email"
      required
      autofocus
    >
  </div>

  <div class="mb-3">
    <label class="form-label-modern" for="login-password">Kata Sandi</label>
    <input
      type="password"
      id="login-password"
      name="password"
      placeholder="Masukkan kata sandi"
      class="form-control-modern"
      autocomplete="current-password"
      required
    >
  </div>

  <button type="submit" class="btn-tt btn-tt-primary w-100 mt-2">
    Masuk ke Akun
  </button>

  <div class="mt-4 pt-3 border-top text-center small tt-muted">
    Belum memiliki akun mahasiswa?
    <a href="<?= url('/register.php') ?>" class="tt-link-primary font-display">Daftar Sekarang</a>
  </div>
</form>
