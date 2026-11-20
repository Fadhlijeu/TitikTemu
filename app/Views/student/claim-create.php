<div style="max-width: 800px;">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Verifikasi Kepemilikan</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Pengajuan Klaim Barang</h1>
    <p style="color: var(--tt-ink-light); font-size: 0.94rem; margin-top: 0.5rem; line-height: 1.5;">
      Anda mengajukan klaim atas barang temuan yang dilaporkan di sistem. Administrator akan meninjau bukti Anda.
    </p>
  </div>

  <!-- Preview Target Item -->
  <div class="card reveal-fade-up" style="padding: 1.25rem; margin-bottom: 1.75rem; background: var(--tt-surface-alt); display: flex; gap: 1.25rem; align-items: center; flex-wrap: wrap;">
    <img src="<?= asset($report['primary_image']) ?>" alt="Target Item" style="width: 88px; height: 68px; object-fit: cover; border-radius: var(--tt-radius-sm); border: 1px solid var(--tt-border);">
    <div>
      <span style="font-family: var(--tt-font-mono); font-size: 0.75rem; color: var(--tt-muted);">#<?= e($report['reference_code']) ?></span>
      <h3 style="font-size: 1.2rem; color: var(--tt-ink); margin: 0.2rem 0;"><?= e($report['title']) ?></h3>
      <div style="font-size: 0.85rem; color: var(--tt-ink-light);">
        Ditemukan di: <strong><?= e($report['location_name']) ?></strong> &bull; <strong><?= format_date($report['event_date']) ?></strong>
      </div>
    </div>
  </div>

  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 2rem);">
    <form action="<?= url('/claim-create.php') ?>" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="report_id" value="<?= $report['id'] ?>">

      <div class="form-group">
        <label class="form-label" for="claim-msg">Penjelasan Kepemilikan & Ciri Khusus Barang *</label>
        <textarea id="claim-msg" name="claim_message" class="form-control" style="min-height: 140px;" placeholder="Jelaskan secara rinci mengapa barang ini milik Anda: ciri rahasia yang belum diumumkan (stiker khusus, nomor seri, isi dompet/tas, goresan tertentu, atau wallpaper layar)..." required><?= e(old('claim_message')) ?></textarea>
        <div class="form-hint">Penjelasan minimal 20 karakter. Semakin rinci informasi Anda, semakin cepat admin memvalidasi klaim.</div>
      </div>

      <?php if (!empty($userLostReports)): ?>
        <div class="form-group">
          <label class="form-label" for="related-report">Tautkan Laporan Barang Hilang Saya yang Relevan (Opsional)</label>
          <select id="related-report" name="related_lost_report_id" class="form-control">
            <option value="">-- Tidak ada / Buat klaim mandiri --</option>
            <?php foreach ($userLostReports as $lr): ?>
              <option value="<?= $lr['id'] ?>">
                #<?= e($lr['reference_code']) ?> - <?= e($lr['title']) ?> (Hilang: <?= format_date($lr['event_date']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-hint">Jika disetujui, laporan kehilangan Anda akan otomatis ditandai sebagai Selesai.</div>
        </div>
      <?php endif; ?>

      <div class="form-group">
        <label class="form-label" for="evidence-file">Unggah Dokumen Bukti Kepemilikan (Foto Faktur / Dus / Foto Bersama Barang / Dokumen Sah)</label>
        <input type="file" id="evidence-file" name="evidence" accept="image/jpeg,image/png,image/webp,application/pdf,image/svg+xml" class="form-control">
        <div class="form-hint">Format file: JPG, PNG, WebP, atau PDF (Maksimal 5MB).</div>
      </div>

      <div style="background: var(--tt-bg); padding: 1.15rem; border-radius: var(--tt-radius-sm); border-left: 3px solid var(--tt-coral); margin: 1.5rem 0; font-size: 0.85rem; color: var(--tt-ink);">
        <strong>Pernyataan Kejujuran:</strong> Klaim palsu terhadap barang yang bukan hak milik Anda dapat dikenakan sanksi tata tertib mahasiswa sesuai peraturan kampus.
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 1rem; flex-wrap: wrap;">
        <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Kirimkan Pengajuan Klaim</button>
      </div>
    </form>
  </div>
</div>
