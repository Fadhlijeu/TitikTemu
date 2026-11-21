<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h1 class="h3 fw-bold text-dark font-display mb-1">Pengajuan Klaim Kepemilikan</h1>
        <p class="text-muted small mb-0">Sertakan bukti kepemilikan dan ciri khusus untuk diverifikasi oleh administrator.</p>
      </div>
      <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">&larr; Kembali</a>
    </div>

    <!-- Target Item Preview -->
    <div class="surface-card p-3 mb-4" style="background: var(--tt-surface-muted);">
      <div class="d-flex align-items-center gap-3">
        <img src="<?= asset($report['primary_image']) ?>" alt="Target Item" class="rounded border" style="width: 80px; height: 60px; object-fit: cover;">
        <div>
          <span class="font-mono text-muted small">#<?= e($report['reference_code']) ?></span>
          <h3 class="h6 fw-bold text-dark font-display mb-1"><?= e($report['title']) ?></h3>
          <div class="text-muted small">
            Ditemukan di: <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="surface-card p-4 p-sm-5 mb-4">
      <form action="<?= url('/claim-create.php') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="report_id" value="<?= $report['id'] ?>">

        <div class="mb-3">
          <label class="form-label-modern" for="claim-msg">Penjelasan Ciri Khusus &amp; Bukti Kepemilikan *</label>
          <textarea id="claim-msg" name="claim_message" rows="5" class="form-control-modern" placeholder="Jelaskan secara rinci ciri fisik, nomor seri, isi, stiker rahasia, atau tanda pengenal khusus yang membuktikan barang ini milik Anda..." required><?= e(old('claim_message')) ?></textarea>
          <div class="small text-muted mt-1">Minimal 20 karakter. Semakin detail penjelasan Anda, semakin cepat admin memvalidasi klaim.</div>
        </div>

        <?php if (!empty($userLostReports)): ?>
          <div class="mb-3">
            <label class="form-label-modern" for="rel-report">Tautkan Laporan Kehilangan Saya (Opsional)</label>
            <select id="rel-report" name="related_lost_report_id" class="form-select-modern">
              <option value="">-- Tidak ada / Buat klaim mandiri --</option>
              <?php foreach ($userLostReports as $lr): ?>
                <option value="<?= $lr['id'] ?>">
                  #<?= e($lr['reference_code']) ?> - <?= e($lr['title']) ?> (Hilang: <?= format_date($lr['event_date']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <div class="small text-muted mt-1">Jika klaim disetujui, laporan kehilangan ini otomatis ditandai Selesai.</div>
          </div>
        <?php endif; ?>

        <div class="mb-4">
          <label class="form-label-modern" for="evidence-file">Unggah Berkas Bukti (Foto Faktur / Dus / Tanda Pengenal, Maks 5MB)</label>
          <input type="file" id="evidence-file" name="evidence" accept="image/jpeg,image/png,image/webp,application/pdf" class="form-control-modern">
          <div class="small text-muted mt-1">Format file: JPG, PNG, WebP, atau PDF.</div>
        </div>

        <div class="surface-card p-3 mb-4" style="background: #fffbeb; border-color: #fde68a;">
          <div class="small text-dark">
            <strong>Peringatan Integritas:</strong> Pengajuan klaim palsu atas barang yang bukan milik Anda dapat dikenakan sanksi tata tertib sivitas akademika sesuai regulasi kampus.
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
          <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn-tactile btn-tactile-secondary">Batal</a>
          <button type="submit" class="btn-tactile btn-tactile-primary">Kirimkan Pengajuan Klaim</button>
        </div>
      </form>
    </div>
  </div>
</div>
