<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-7">
    <div class="card mb-4">
      <div class="card-header">
        <span>Pengaturan Profil Akun</span>
      </div>
      <div class="card-body p-4">
        <form action="<?= url('/profile.php') ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="prof-name">Nama Lengkap *</label>
            <input type="text" id="prof-name" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="prof-email">Email Kampus (Identitas Login)</label>
            <input type="email" id="prof-email" value="<?= e($user['email']) ?>" class="form-control bg-light" disabled>
            <div class="form-text small">Email terdaftar digunakan sebagai identitas akun kampus dan tidak dapat diubah sendiri.</div>
          </div>

          <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary" for="prof-phone">Nomor Telepon / WhatsApp</label>
            <input type="text" id="prof-phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="081234567890" class="form-control">
          </div>

          <div class="border-top pt-3 mb-4">
            <h6 class="fw-bold mb-2">Ganti Kata Sandi</h6>
            <p class="text-secondary small mb-3">Biarkan kolom di bawah kosong jika Anda tidak ingin mengubah kata sandi.</p>

            <div class="mb-3">
              <label class="form-label small fw-semibold text-secondary" for="prof-password">Kata Sandi Baru (Minimal 6 Karakter)</label>
              <input type="password" id="prof-password" name="new_password" placeholder="••••••••" class="form-control">
            </div>
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
