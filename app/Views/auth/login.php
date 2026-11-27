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
      placeholder="nama@titiktemu.test"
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
    <a href="<?= url('/register.php') ?>" class="fw-bold text-decoration-none font-display">Daftar Sekarang</a>
  </div>

  <div class="auth-demo-box">
    <div class="fw-bold font-mono mb-1">AKUN DEMO PENGUJIAN</div>
    <div>&bull; Admin: <code class="auth-demo-code">admin@titiktemu.test</code> / <code class="auth-demo-code">admin123</code></div>
    <div>&bull; Mahasiswa: <code class="auth-demo-code">student@titiktemu.test</code> / <code class="auth-demo-code">student123</code></div>
  </div>
</form>
