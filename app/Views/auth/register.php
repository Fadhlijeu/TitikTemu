<h1 class="h4 fw-bold font-display mb-1">Daftar Akun Mahasiswa</h1>
<p class="tt-muted small mb-4">Buat akun baru untuk mulai melaporkan kehilangan, penemuan, atau klaim barang.</p>

<form action="<?= url('/register.php') ?>" method="POST">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label-modern" for="reg-name">Nama Lengkap *</label>
    <input
      type="text"
      id="reg-name"
      name="full_name"
      value="<?= e(old('full_name')) ?>"
      placeholder="Contoh: Nadia Kusuma"
      class="form-control-modern"
      autocomplete="name"
      minlength="3"
      maxlength="100"
      required
      autofocus
    >
  </div>

  <div class="mb-3">
    <label class="form-label-modern" for="reg-email">Email Kampus *</label>
    <input
      type="email"
      id="reg-email"
      name="email"
      value="<?= e(old('email')) ?>"
      placeholder="nama@titiktemu.test"
      class="form-control-modern"
      autocomplete="email"
      required
    >
  </div>

  <div class="mb-3">
    <label class="form-label-modern" for="reg-phone">Nomor WhatsApp (Opsional)</label>
    <input
      type="text"
      id="reg-phone"
      name="phone"
      value="<?= e(old('phone')) ?>"
      placeholder="081234567890"
      class="form-control-modern"
      autocomplete="tel"
      maxlength="30"
    >
  </div>

  <div class="form-grid-2 mb-3">
    <div>
      <label class="form-label-modern" for="reg-password">Kata Sandi *</label>
      <input
        type="password"
        id="reg-password"
        name="password"
        placeholder="Minimal 6 karakter"
        class="form-control-modern"
        autocomplete="new-password"
        minlength="6"
        required
      >
    </div>
    <div>
      <label class="form-label-modern" for="reg-confirm">Konfirmasi Sandi *</label>
      <input
        type="password"
        id="reg-confirm"
        name="password_confirmation"
        placeholder="Ulangi kata sandi"
        class="form-control-modern"
        autocomplete="new-password"
        minlength="6"
        required
      >
    </div>
  </div>

  <button type="submit" class="btn-tt btn-tt-primary w-100 mt-2">
    Daftarkan Akun
  </button>

  <div class="mt-4 pt-3 border-top text-center small tt-muted">
    Sudah memiliki akun?
    <a href="<?= url('/login.php') ?>" class="fw-bold text-decoration-none font-display">Masuk di sini</a>
  </div>
</form>
