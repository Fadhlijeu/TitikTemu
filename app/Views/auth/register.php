<form action="<?= url('/register.php') ?>" method="POST" class="auth-form">
  <?= csrf_field() ?>

  <div class="form-group">
    <label class="form-label" for="reg-name">Nama Lengkap</label>
    <input type="text" id="reg-name" name="full_name" value="<?= e(old('full_name')) ?>" placeholder="Muhammad Fadhlur" class="form-control" required autofocus>
  </div>

  <div class="form-group">
    <label class="form-label" for="reg-email">Email Kampus</label>
    <input type="email" id="reg-email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@titiktemu.test" class="form-control" required>
  </div>

  <div class="form-group">
    <label class="form-label" for="reg-phone">Nomor WhatsApp / Kontak (Opsional)</label>
    <input type="text" id="reg-phone" name="phone" value="<?= e(old('phone')) ?>" placeholder="081234567890" class="form-control">
  </div>

  <div class="form-group">
    <label class="form-label" for="reg-password">Kata Sandi (Minimal 6 karakter)</label>
    <input type="password" id="reg-password" name="password" placeholder="••••••••" class="form-control" required>
  </div>

  <div class="form-group">
    <label class="form-label" for="reg-password-confirm">Konfirmasi Kata Sandi</label>
    <input type="password" id="reg-password-confirm" name="password_confirmation" placeholder="••••••••" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-primary btn-block" style="margin-top: 0.75rem;">
    Daftar Sekarang
  </button>

  <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--tt-border-subtle); text-align: center; font-size: 0.88rem; color: var(--tt-ink-light);">
    Sudah memiliki akun? <a href="<?= url('/login.php') ?>" style="font-weight: 700; color: var(--tt-forest); text-decoration: none;">Masuk di sini</a>
  </div>
</form>
