<form action="<?= url('/register.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="form-group">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="full_name" value="<?= e(old('full_name')) ?>" placeholder="Muhammad Fadhlur" class="form-control" required autofocus>
  </div>

  <div class="form-group">
    <label class="form-label">Email Kampus</label>
    <input type="email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@titiktemu.test" class="form-control" required>
  </div>

  <div class="form-group">
    <label class="form-label">Nomor WhatsApp / Kontak (Opsional)</label>
    <input type="text" name="phone" value="<?= e(old('phone')) ?>" placeholder="081234567890" class="form-control">
  </div>

  <div class="form-group">
    <label class="form-label">Kata Sandi (Minimal 6 karakter)</label>
    <input type="password" name="password" placeholder="••••••••" class="form-control" required>
  </div>

  <div class="form-group">
    <label class="form-label">Konfirmasi Kata Sandi</label>
    <input type="password" name="password_confirmation" placeholder="••••••••" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Daftar Sekarang</button>

  <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border-subtle); text-align: center; font-size: 0.88rem;">
    Sudah memiliki akun? <a href="<?= url('/login.php') ?>" style="font-weight: 700;">Masuk di sini</a>
  </div>
</form>
