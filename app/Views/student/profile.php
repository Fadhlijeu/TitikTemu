<div style="max-width: 650px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Pengaturan Akun</span>
    <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Profil Mahasiswa</h1>
  </div>

  <div class="card" style="padding: 2rem;">
    <form action="<?= url('/profile.php') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label">Nama Lengkap *</label>
        <input type="text" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Email Kampus (Identitas Login)</label>
        <input type="email" value="<?= e($user['email']) ?>" class="form-control" style="background-color: #f5f5f5;" disabled>
        <div class="form-hint">Email kampus terdaftar tidak dapat diubah secara mandiri.</div>
      </div>

      <div class="form-group">
        <label class="form-label">Nomor Telepon / WhatsApp</label>
        <input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="081234567890" class="form-control">
      </div>

      <div style="margin: 2rem 0; padding-top: 1.5rem; border-top: 1px solid var(--color-border-subtle);">
        <h3 style="font-size: 1.1rem; margin-bottom: 0.35rem;">Ganti Kata Sandi</h3>
        <p style="font-size: 0.85rem; color: var(--color-muted); margin-bottom: 1rem;">
          Biarkan kosong jika Anda tidak ingin mengubah kata sandi akun saat ini.
        </p>

        <div class="form-group">
          <label class="form-label">Kata Sandi Baru (Minimal 6 Karakter)</label>
          <input type="password" name="new_password" placeholder="••••••••" class="form-control">
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem;">
        <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
      </div>
    </form>
  </div>
</div>
