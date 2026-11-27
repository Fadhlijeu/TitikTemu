<?php
$selectedLostReportId = (string)old('related_lost_report_id', (string)($recommendedLostReportId ?? ''));
?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="page-header-actions">
      <div>
        <h1 class="h3 fw-bold font-display mb-1">Pengajuan Klaim Kepemilikan</h1>
        <p class="tt-muted small mb-0">Jelaskan ciri khusus barang dan lampirkan bukti kepemilikan untuk diverifikasi admin.</p>
      </div>
      <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">&larr; Kembali</a>
    </div>

    <!-- Target Found Item Preview -->
    <div class="surface-card mb-4">
      <div class="surface-card-body">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <img src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" class="admin-thumb">
          <div>
            <span class="item-card-ref">#<?= e($report['reference_code']) ?></span>
            <h2 class="h6 fw-bold font-display mb-1"><?= e($report['title']) ?></h2>
            <div class="tt-muted small">
              Ditemukan di: <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Claim Submission Form -->
    <div class="evidence-desk-card mb-4">
      <div class="evidence-desk-topbar">
        <span class="fw-bold font-display">Formulir Verifikasi Pemilik Sah</span>
        <span class="evidence-desk-stamp">KLAIM #<?= e($report['reference_code']) ?></span>
      </div>
      <div class="surface-card-body">
        <form action="<?= url('/claim-create.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="report_id" value="<?= (int)$report['id'] ?>">

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">01</span>
              <h2 class="form-section-title">Bukti Ciri Khusus &amp; Penautan Laporan</h2>
            </div>

            <div class="mb-3">
              <label class="form-label-modern" for="claim-msg">Penjelasan Ciri Khusus &amp; Bukti Kepemilikan *</label>
              <textarea
                id="claim-msg"
                name="claim_message"
                rows="5"
                class="form-control-modern"
                placeholder="Jelaskan ciri fisik, nomor seri, isi, stiker rahasia, atau tanda pengenal khusus yang membuktikan barang ini milik Anda..."
                minlength="20"
                required
              ><?= e(old('claim_message')) ?></textarea>
              <div class="form-meta-row">
                <span class="form-helper-text">Minimal 20 karakter. Semakin spesifik ciri rahasia yang cocok, semakin cepat proses verifikasi.</span>
                <span class="form-char-counter" data-char-target="claim-msg" data-char-min="20">0 karakter (min 20)</span>
              </div>
            </div>

            <?php if (!empty($userLostReports)): ?>
              <div>
                <label class="form-label-modern" for="rel-report">Tautkan Laporan Kehilangan Saya (Opsional)</label>
                <select id="rel-report" name="related_lost_report_id" class="form-select-modern">
                  <option value="">-- Tidak menautkan laporan kehilangan --</option>
                  <?php foreach ($userLostReports as $lr): ?>
                    <option value="<?= (int)$lr['id'] ?>" <?= $selectedLostReportId === (string)$lr['id'] ? 'selected' : '' ?>>
                      #<?= e($lr['reference_code']) ?> &ndash; <?= e($lr['title']) ?> (Hilang: <?= format_date($lr['event_date']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
                <div class="form-helper-text">
                  <?php if (!empty($recommendedLostReportId)): ?>
                    Sistem otomatis merekomendasikan laporan kehilangan Anda yang paling cocok.
                  <?php else: ?>
                    Jika klaim disetujui, laporan kehilangan yang ditautkan otomatis berstatus Selesai.
                  <?php endif; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">02</span>
              <h2 class="form-section-title">Unggah Berkas Pendukung</h2>
            </div>

            <div>
              <label class="form-label-modern" for="evidence-file">Berkas Bukti Pendukung (Foto Faktur / Dus / ID, Maks 5MB)</label>
              <div class="upload-zone">
                <div class="upload-zone-prompt">Pilih atau seret berkas bukti ke area ini</div>
                <input
                  type="file"
                  id="evidence-file"
                  name="evidence"
                  accept="image/jpeg,image/png,image/webp,application/pdf"
                  class="form-control-modern"
                  data-upload-input
                  data-max-files="1"
                  data-max-size-mb="5"
                  data-upload-preview="#evidence-preview"
                >
                <div class="form-helper-text">Format yang diizinkan: JPG, PNG, WebP, atau PDF (SVG tidak diizinkan).</div>
              </div>
              <div id="evidence-preview" class="upload-preview-grid" data-upload-preview></div>
            </div>
          </div>

          <div class="callout-box callout-box--warning mb-4">
            <div class="small">
              <strong>Peringatan Integritas:</strong> Pengajuan klaim palsu atas barang yang bukan milik Anda akan ditolak dan tercatat dalam audit sistem kampus.
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary">Batal</a>
            <button type="submit" class="btn-tt btn-tt-primary">Kirimkan Pengajuan Klaim</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
