<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-7">
    <div class="page-header-actions">
      <div>
        <h1 class="h3 fw-bold font-display mb-1">Pengaturan Profil Akun</h1>
        <p class="tt-muted small mb-0">Kelola identitas diri, kontak mahasiswa, dan keamanan kata sandi Anda.</p>
      </div>
      <a href="<?= url('/dashboard.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">&larr; Dashboard</a>
    </div>

    <div class="surface-card mb-4">
      <div class="surface-card-body">
        <form action="<?= url('/profile.php') ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label-modern" for="prof-name">Nama Lengkap *</label>
            <input
              type="text"
              id="prof-name"
              name="full_name"
              value="<?= e(old('full_name', (string)$user['full_name'])) ?>"
              class="form-control-modern"
              minlength="3"
              maxlength="100"
              required
            >
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="prof-email">Email Kampus (Identitas Login)</label>
            <input type="email" id="prof-email" value="<?= e($user['email']) ?>" class="form-control-modern" disabled>
            <div class="form-helper-text">Email kampus digunakan sebagai identitas terverifikasi dan tidak dapat diubah mandiri.</div>
          </div>

          <div class="mb-4">
            <label class="form-label-modern" for="prof-phone">Nomor WhatsApp / Kontak</label>
            <input
              type="text"
              id="prof-phone"
              name="phone"
              value="<?= e(old('phone', (string)($user['phone'] ?? ''))) ?>"
              placeholder="081234567890"
              maxlength="30"
              class="form-control-modern"
            >
          </div>

          <div class="border-top pt-4 mb-4">
            <h2 class="h6 fw-bold font-display mb-1">Perbarui Kata Sandi (Opsional)</h2>
            <p class="tt-muted small mb-3">Biarkan ketiga kolom di bawah kosong jika tidak ingin mengganti kata sandi.</p>

            <div class="mb-3">
              <label class="form-label-modern" for="prof-current-password">Kata Sandi Saat Ini</label>
              <input
                type="password"
                id="prof-current-password"
                name="current_password"
                placeholder="Wajib diisi jika mengganti kata sandi"
                autocomplete="current-password"
                class="form-control-modern"
              >
            </div>

            <div class="form-grid-2">
              <div>
                <label class="form-label-modern" for="prof-password">Kata Sandi Baru</label>
                <input
                  type="password"
                  id="prof-password"
                  name="new_password"
                  placeholder="Minimal 6 karakter"
                  autocomplete="new-password"
                  minlength="6"
                  class="form-control-modern"
                >
              </div>
              <div>
                <label class="form-label-modern" for="prof-confirm-password">Konfirmasi Kata Sandi Baru</label>
                <input
                  type="password"
                  id="prof-confirm-password"
                  name="new_password_confirmation"
                  placeholder="Ulangi kata sandi baru"
                  autocomplete="new-password"
                  minlength="6"
                  class="form-control-modern"
                >
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/dashboard.php') ?>" class="btn-tt btn-tt-secondary">Kembali</a>
            <button type="submit" class="btn-tt btn-tt-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
