<form action="<?= url('/login.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="form-group">
    <label class="form-label">Email Kampus</label>
    <input type="email" name="email" value="<?= e(old('email')) ?>" placeholder="nama@mahasiswa.ac.id" class="form-control" required autofocus>
  </div>

  <div class="form-group">
    <label class="form-label">Kata Sandi</label>
    <input type="password" name="password" placeholder="••••••••" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Masuk ke Sistem</button>

  <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--color-border-subtle); text-align: center; font-size: 0.88rem;">
    Belum memiliki akun? <a href="<?= url('/register.php') ?>" style="font-weight: 700;">Daftar Akun Mahasiswa</a>
  </div>

  <!-- Demo Accounts Fast Helper -->
  <div style="margin-top: 1.25rem; background: var(--color-paper); padding: 0.85rem; border-radius: var(--radius-sm); font-size: 0.78rem;">
    <div style="font-weight: 700; color: var(--color-forest); margin-bottom: 0.35rem;">AKUN DEMO PENGUJIAN:</div>
    <div>&bull; Admin: <code>admin@titiktemu.test</code> / <code>admin123</code></div>
    <div>&bull; Mahasiswa: <code>student@titiktemu.test</code> / <code>student123</code></div>
  </div>
</form>
