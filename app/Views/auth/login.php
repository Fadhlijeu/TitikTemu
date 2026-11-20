<form action="<?= url('/login.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label small fw-semibold text-secondary" for="login-email">Email Kampus</label>
    <div class="input-group">
      <span class="input-group-text bg-light text-secondary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
      </span>
      <input type="email" id="login-email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@titiktemu.test" class="form-control" required autofocus>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label small fw-semibold text-secondary" for="login-password">Kata Sandi</label>
    <div class="input-group">
      <span class="input-group-text bg-light text-secondary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
      </span>
      <input type="password" id="login-password" name="password" placeholder="••••••••" class="form-control" required>
    </div>
  </div>

  <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 mt-2">
    Masuk ke Dashboard
  </button>

  <div class="mt-4 pt-3 border-top text-center small text-secondary">
    Belum memiliki akun mahasiswa? <a href="<?= url('/register.php') ?>" class="fw-bold text-primary text-decoration-none">Daftar Sekarang</a>
  </div>

  <!-- Fast Demo Helper -->
  <div class="mt-3 p-3 bg-light rounded border small">
    <div class="fw-bold text-primary mb-1" style="font-size: 0.75rem;">AKUN DEMO PENGUJIAN:</div>
    <div class="text-secondary" style="font-size: 0.78rem;">
      <div>&bull; Admin: <code>admin@titiktemu.test</code> / <code>admin123</code></div>
      <div>&bull; Mahasiswa: <code>student@titiktemu.test</code> / <code>student123</code></div>
    </div>
  </div>
</form>
