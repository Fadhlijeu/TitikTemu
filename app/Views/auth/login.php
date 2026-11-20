<form action="<?= url('/login.php') ?>" method="POST" class="auth-form">
  <?= csrf_field() ?>

  <div class="form-group">
    <label class="form-label" for="login-email">Email Kampus</label>
    <input type="email" id="login-email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@titiktemu.test" class="form-control" required autofocus>
  </div>

  <div class="form-group">
    <label class="form-label" for="login-password">Kata Sandi</label>
    <input type="password" id="login-password" name="password" placeholder="••••••••" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-primary btn-block" style="margin-top: 0.75rem;">
    Masuk ke Sistem
  </button>

  <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--tt-border-subtle); text-align: center; font-size: 0.88rem; color: var(--tt-ink-light);">
    Belum memiliki akun? <a href="<?= url('/register.php') ?>" style="font-weight: 700; color: var(--tt-forest); text-decoration: none;">Daftar Akun Mahasiswa</a>
  </div>

  <!-- Demo Accounts Fast Helper -->
  <div class="demo-credentials-box">
    <div style="font-weight: 700; color: var(--tt-forest); margin-bottom: 0.4rem; font-size: 0.75rem; letter-spacing: 0.05em; text-transform: uppercase;">Akun Demo Pengujian:</div>
    <div style="margin-bottom: 0.25rem;">&bull; Admin: <code>admin@titiktemu.test</code> / <code>admin123</code></div>
    <div>&bull; Mahasiswa: <code>student@titiktemu.test</code> / <code>student123</code></div>
  </div>
</form>
