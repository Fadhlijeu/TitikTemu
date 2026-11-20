<div style="max-width: 650px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Pengaturan Akun</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Profil Mahasiswa</h1>
  </div>

  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 2rem);">
    <form action="<?= url('/profile.php') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label" for="prof-name">Nama Lengkap *</label>
        <input type="text" id="prof-name" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="prof-email">Email Kampus (Identitas Login)</label>
        <input type="email" id="prof-email" value="<?= e($user['email']) ?>" class="form-control" style="background-color: var(--tt-surface-alt); cursor: not-allowed;" disabled>
        <div class="form-hint">Email kampus terdaftar tidak dapat diubah secara mandiri.</div>
      </div>

      <div class="form-group">
        <label class="form-label" for="prof-phone">Nomor Telepon / WhatsApp</label>
        <input type="text" id="prof-phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="081234567890" class="form-control">
      </div>

      <div style="margin: 2rem 0; padding-top: 1.5rem; border-top: 1px solid var(--tt-border-subtle);">
        <h3 style="font-size: 1.15rem; margin-bottom: 0.35rem; color: var(--tt-ink);">Ganti Kata Sandi</h3>
        <p style="font-size: 0.85rem; color: var(--tt-muted); margin-bottom: 1rem;">
          Biarkan kosong jika Anda tidak ingin mengubah kata sandi akun saat ini.
        </p>

        <div class="form-group">
          <label class="form-label" for="prof-newpass">Kata Sandi Baru (Minimal 6 Karakter)</label>
          <input type="password" id="prof-newpass" name="new_password" placeholder="••••••••" class="form-control">
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem;">
        <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
      </div>
    </form>
  </div>
</div>
