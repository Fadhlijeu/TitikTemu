<form action="<?= url('/login.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label-modern" for="login-email">Email Kampus</label>
    <div class="position-relative">
      <input type="email" id="login-email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@titiktemu.test" class="form-control-modern pe-4" required autofocus>
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label-modern" for="login-password">Kata Sandi</label>
    <div class="position-relative">
      <input type="password" id="login-password" name="password" placeholder="••••••••" class="form-control-modern pe-4" required>
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="position-absolute end-0 top-50 translate-middle-y me-3 text-muted"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
    </div>
  </div>

  <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center py-2 mt-2">
    Masuk ke Akun
  </button>

  <div class="mt-4 pt-3 border-top text-center small text-muted">
    Belum memiliki akun mahasiswa? <a href="<?= url('/register.php') ?>" class="fw-bold text-primary text-decoration-none font-display">Daftar Sekarang</a>
  </div>

  <!-- Fast Demo Helper -->
  <div class="mt-3 p-3 surface-card small" style="background: var(--tt-surface-muted);">
    <div class="fw-bold text-primary mb-1 font-mono" style="font-size: 0.72rem;">AKUN DEMO PENGUJIAN:</div>
    <div class="text-muted" style="font-size: 0.78rem;">
      <div>&bull; Admin: <code class="font-mono">admin@titiktemu.test</code> / <code class="font-mono">admin123</code></div>
      <div>&bull; Mahasiswa: <code class="font-mono">student@titiktemu.test</code> / <code class="font-mono">student123</code></div>
    </div>
  </div>
</form>
