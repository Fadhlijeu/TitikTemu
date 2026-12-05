<?php
$isFoundOffer = !empty($isFoundOffer);
$oppositeReports = $userOppositeReports ?? ($userLostReports ?? []);
$recommendedOppId = $recommendedReportId ?? ($recommendedLostReportId ?? '');
$selectedRelatedId = (string)old('related_report_id', (string)old('related_lost_report_id', (string)$recommendedOppId));
?>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="page-header-actions">
      <div>
        <h1 class="h3 fw-bold font-display mb-1">
          <?= $isFoundOffer ? 'Konfirmasi Penemuan Barang' : 'Pengajuan Klaim Kepemilikan' ?>
        </h1>
        <p class="tt-muted small mb-0">
          <?= $isFoundOffer
              ? 'Beri tahu mahasiswa pelapor lokasi dan kondisi barang yang Anda temukan untuk koordinasi serah terima langsung.'
              : 'Jelaskan ciri khusus barang dan lampirkan bukti pendukung agar pelapor dapat menyetujui serah terima langsung.' ?>
        </p>
      </div>
      <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">&larr; Kembali</a>
    </div>

    <!-- Target Item Preview -->
    <div class="surface-card mb-4">
      <div class="surface-card-body">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <img src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" class="admin-thumb">
          <div>
            <span class="item-card-ref">#<?= e($report['reference_code']) ?></span>
            <h2 class="h6 fw-bold font-display mb-1"><?= e($report['title']) ?></h2>
            <div class="tt-muted small">
              <?= $isFoundOffer ? 'Dilaporkan hilang di:' : 'Ditemukan di:' ?>
              <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Handover Submission Form -->
    <div class="evidence-desk-card mb-4">
      <div class="evidence-desk-topbar">
        <span class="fw-bold font-display">
          <?= $isFoundOffer ? 'Formulir Penawaran Pengembalian Barang' : 'Formulir Verifikasi Pemilik Sah' ?>
        </span>
        <span class="evidence-desk-stamp">
          <?= $isFoundOffer ? 'TEMUAN' : 'KLAIM' ?> #<?= e($report['reference_code']) ?>
        </span>
      </div>
      <div class="surface-card-body">
        <form action="<?= url('/claim-create.php') ?>" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="report_id" value="<?= (int)$report['id'] ?>">

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">01</span>
              <h2 class="form-section-title">
                <?= $isFoundOffer ? 'Keterangan Penemuan &amp; Penautan Laporan' : 'Bukti Ciri Khusus &amp; Penautan Laporan' ?>
              </h2>
            </div>

            <div class="mb-3">
              <label class="form-label-modern" for="claim-msg">
                <?= $isFoundOffer
                    ? 'Penjelasan Lokasi &amp; Kondisi Penemuan Barang *'
                    : 'Penjelasan Ciri Khusus &amp; Bukti Kepemilikan *' ?>
              </label>
              <textarea
                id="claim-msg"
                name="claim_message"
                rows="5"
                class="form-control-modern"
                placeholder="<?= $isFoundOffer
                    ? 'Jelaskan di mana Anda menemukan barang ini, kondisi fisik saat ditemukan, dan waktu luang di kampus untuk menyerahkannya kepada pelapor...'
                    : 'Jelaskan ciri fisik, nomor seri, isi, stiker rahasia, atau tanda pengenal khusus yang membuktikan barang ini milik Anda...' ?>"
                minlength="20"
                required
              ><?= e(old('claim_message')) ?></textarea>
              <div class="form-meta-row">
                <span class="form-helper-text">
                  <?= $isFoundOffer
                      ? 'Minimal 20 karakter. Penjelasan ini dikirim langsung ke mahasiswa pelapor agar ia dapat menerima pengajuan serah terima.'
                      : 'Minimal 20 karakter. Semakin spesifik ciri yang Anda sebutkan, semakin mudah pelapor memverifikasi kepemilikan Anda.' ?>
                </span>
                <span class="form-char-counter" data-char-target="claim-msg" data-char-min="20">0 karakter (min 20)</span>
              </div>
            </div>

            <?php if (!empty($oppositeReports)): ?>
              <div>
                <label class="form-label-modern" for="rel-report">
                  <?= $isFoundOffer
                      ? 'Tautkan Laporan Temuan Saya (Opsional)'
                      : 'Tautkan Laporan Kehilangan Saya (Opsional)' ?>
                </label>
                <select id="rel-report" name="related_report_id" class="form-select-modern">
                  <option value="">
                    <?= $isFoundOffer
                        ? '-- Tidak menautkan laporan temuan --'
                        : '-- Tidak menautkan laporan kehilangan --' ?>
                  </option>
                  <?php foreach ($oppositeReports as $oppRep): ?>
                    <option value="<?= (int)$oppRep['id'] ?>" <?= $selectedRelatedId === (string)$oppRep['id'] ? 'selected' : '' ?>>
                      #<?= e($oppRep['reference_code']) ?> &ndash; <?= e($oppRep['title']) ?> (<?= $isFoundOffer ? 'Ditemukan' : 'Hilang' ?>: <?= format_date($oppRep['event_date']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
                <div class="form-helper-text">
                  <?php if (!empty($recommendedOppId)): ?>
                    Sistem otomatis merekomendasikan laporan Anda yang paling cocok.
                  <?php else: ?>
                    Jika serah terima disepakati dan dikonfirmasi kedua pihak, laporan tertaut otomatis berstatus selesai.
                  <?php endif; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <div class="form-section-block">
            <div class="form-section-head">
              <span class="form-section-step" aria-hidden="true">02</span>
              <h2 class="form-section-title">Unggah Foto / Berkas Pendukung (Opsional)</h2>
            </div>

            <div>
              <label class="form-label-modern" for="evidence-file">
                <?= $isFoundOffer
                    ? 'Foto Barang yang Ditemukan (Maks 5MB)'
                    : 'Berkas Bukti Kepemilikan (Foto Barang Sebelumnya / Nota / Ciri Khusus, Maks 5MB)' ?>
              </label>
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

          <div class="callout-box callout-box--info mb-4">
            <div class="small">
              <strong>Serah Terima Antar Mahasiswa:</strong> Pengajuan ini langsung diteruskan ke pelapor tanpa harus menunggu persetujuan admin atau pengumpulan di posko/satpam. Kontak hanya dibuka jika pelapor menyetujui pengajuan Anda, dan status barang selesai setelah kedua pihak menekan <em>Terima Serah Terima</em>.
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary">Batal</a>
            <button type="submit" class="btn-tt <?= $isFoundOffer ? 'btn-tt-lost' : 'btn-tt-primary' ?>">
              <?= $isFoundOffer ? 'Kirim Konfirmasi Penemuan' : 'Kirimkan Pengajuan Klaim' ?>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
