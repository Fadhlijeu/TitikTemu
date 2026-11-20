<form action="<?= url('/register.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label small fw-semibold text-secondary" for="reg-name">Nama Lengkap</label>
    <input type="text" id="reg-name" name="full_name" value="<?= e(old('full_name')) ?>" placeholder="Muhammad Fadhlur" class="form-control" required autofocus>
  </div>

  <div class="mb-3">
    <label class="form-label small fw-semibold text-secondary" for="reg-email">Email Kampus</label>
    <input type="email" id="reg-email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@titiktemu.test" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label small fw-semibold text-secondary" for="reg-phone">Nomor WhatsApp (Opsional)</label>
    <input type="text" id="reg-phone" name="phone" value="<?= e(old('phone')) ?>" placeholder="081234567890" class="form-control">
  </div>

  <div class="row g-2 mb-3">
    <div class="col-sm-6">
      <label class="form-label small fw-semibold text-secondary" for="reg-password">Kata Sandi</label>
      <input type="password" id="reg-password" name="password" placeholder="••••••••" class="form-control" required>
    </div>
    <div class="col-sm-6">
      <label class="form-label small fw-semibold text-secondary" for="reg-confirm">Konfirmasi Sandi</label>
      <input type="password" id="reg-confirm" name="password_confirmation" placeholder="••••••••" class="form-control" required>
    </div>
  </div>

  <button type="submit" class="btn btn-primary w-100 fw-semibold py-2 mt-2">
    Daftarkan Akun
  </button>

  <div class="mt-4 pt-3 border-top text-center small text-secondary">
    Sudah memiliki akun? <a href="<?= url('/login.php') ?>" class="fw-bold text-primary text-decoration-none">Masuk di sini</a>
  </div>
</form>
