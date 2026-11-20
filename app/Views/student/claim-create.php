<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h1 class="h4 fw-bold text-dark mb-1">Pengajuan Klaim Kepemilikan</h1>
        <p class="text-secondary small mb-0">Sertakan bukti kepemilikan dan ciri khusus untuk diverifikasi oleh administrator.</p>
      </div>
      <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn btn-sm btn-outline-secondary">&larr; Kembali</a>
    </div>

    <!-- Target Item Preview -->
    <div class="card mb-4 bg-light border">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <img src="<?= asset($report['primary_image']) ?>" alt="Target Item" class="rounded border" style="width: 80px; height: 60px; object-fit: cover;">
        <div>
          <span class="font-monospace text-secondary small">#<?= e($report['reference_code']) ?></span>
          <h6 class="fw-bold text-dark mb-1"><?= e($report['title']) ?></h6>
          <div class="text-secondary small">
            Ditemukan di: <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="card mb-4">
      <div class="card-body p-4">
        <form action="<?= url('/claim-create.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="report_id" value="<?= $report['id'] ?>">

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary" for="claim-msg">Penjelasan Ciri Khusus & Bukti Kepemilikan *</label>
            <textarea id="claim-msg" name="claim_message" rows="5" class="form-control" placeholder="Jelaskan secara rinci ciri fisik, nomor seri, isi, stiker rahasia, atau tanda pengenal khusus yang membuktikan barang ini milik Anda..." required><?= e(old('claim_message')) ?></textarea>
            <div class="form-text small">Minimal 20 karakter. Semakin detail penjelasan Anda, semakin cepat admin memvalidasi klaim.</div>
          </div>

          <?php if (!empty($userLostReports)): ?>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-secondary" for="rel-report">Tautkan Laporan Kehilangan Saya (Opsional)</label>
              <select id="rel-report" name="related_lost_report_id" class="form-select">
                <option value="">-- Tidak ada / Buat klaim mandiri --</option>
                <?php foreach ($userLostReports as $lr): ?>
                  <option value="<?= $lr['id'] ?>">
                    #<?= e($lr['reference_code']) ?> - <?= e($lr['title']) ?> (Hilang: <?= format_date($lr['event_date']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="form-text small">Jika klaim disetujui, laporan kehilangan ini otomatis berstatus Selesai.</div>
            </div>
          <?php endif; ?>

          <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary" for="evidence-file">Unggah Berkas Bukti (Foto Faktur / Dus / Tanda Pengenal, Maks 5MB)</label>
            <input type="file" id="evidence-file" name="evidence" accept="image/jpeg,image/png,image/webp,application/pdf" class="form-control">
            <div class="form-text small">Format file: JPG, PNG, WebP, atau PDF.</div>
          </div>

          <div class="alert alert-warning small mb-4 py-2">
            <strong>Peringatan Tata Tertib:</strong> Pengajuan klaim palsu atas barang yang bukan milik Anda dapat dikenakan sanksi tata tertib mahasiswa sesuai regulasi kampus.
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/item.php?id=' . $report['id']) ?>" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">Kirimkan Pengajuan Klaim</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
