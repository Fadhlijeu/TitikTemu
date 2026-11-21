<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-7">
    <div class="surface-card p-4 p-sm-5 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h1 class="h3 fw-bold text-dark font-display mb-1">Pengaturan Profil Akun</h1>
          <p class="text-muted small mb-0">Kelola identitas diri dan informasi kontak civitas akademika.</p>
        </div>
      </div>

      <form action="<?= url('/profile.php') ?>" method="POST">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label class="form-label-modern" for="prof-name">Nama Lengkap *</label>
          <input type="text" id="prof-name" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control-modern" required>
        </div>

        <div class="mb-3">
          <label class="form-label-modern" for="prof-email">Email Kampus (Identitas Login)</label>
          <input type="email" id="prof-email" value="<?= e($user['email']) ?>" class="form-control-modern" style="background: var(--tt-surface-muted);" disabled>
          <div class="small text-muted mt-1">Email kampus digunakan sebagai identitas terverifikasi dan tidak dapat diubah mandiri.</div>
        </div>

        <div class="mb-4">
          <label class="form-label-modern" for="prof-phone">Nomor WhatsApp / Kontak</label>
          <input type="text" id="prof-phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="081234567890" class="form-control-modern">
        </div>

        <div class="border-top pt-4 mb-4">
          <h2 class="h6 fw-bold text-dark font-display mb-1">Perbarui Kata Sandi</h2>
          <p class="text-muted small mb-3">Biarkan kolom di bawah kosong jika Anda tidak ingin mengubah sandi.</p>

          <div class="mb-3">
            <label class="form-label-modern" for="prof-password">Kata Sandi Baru (Minimal 6 Karakter)</label>
            <input type="password" id="prof-password" name="new_password" placeholder="••••••••" class="form-control-modern">
          </div>
        </div>

        <div class="d-flex justify-content-end">
          <button type="submit" class="btn-tactile btn-tactile-primary px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
