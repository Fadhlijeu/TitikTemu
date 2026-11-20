<div class="mb-3">
  <a href="<?= url('/admin/claims.php') ?>" class="text-decoration-none text-secondary small">&larr; Kembali ke Daftar Klaim</a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h4 fw-bold text-dark mb-1">Verifikasi Bukti Klaim #<?= $claim['id'] ?></h1>
    <p class="text-secondary small mb-0">Periksa kesesuaian ciri barang temuan dan bukti kepemilikan yang diajukan pemohon.</p>
  </div>
  <div>
    <?= status_badge($claim['status']) ?>
  </div>
</div>

<div class="row g-4">
  <!-- Left Column: Item vs Claimant Comparison -->
  <div class="col-12 col-lg-7">
    <!-- Item Details Card -->
    <div class="card mb-4">
      <div class="card-header">
        1. Fisik Barang Temuan Kampus
      </div>
      <div class="card-body p-3">
        <div class="d-flex gap-3 align-items-start mb-3">
          <img src="<?= asset($report['primary_image']) ?>" alt="Barang" class="rounded border" style="width: 100px; height: 75px; object-fit: cover;">
          <div>
            <span class="font-monospace text-secondary small">#<?= e($report['reference_code']) ?></span>
            <h6 class="fw-bold text-dark mb-1"><?= e($report['title']) ?></h6>
            <div class="text-secondary small">
              Lokasi: <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
            </div>
          </div>
        </div>

        <?php if (!empty($report['private_details'])): ?>
          <div class="secret-details-box">
            <div class="fw-bold small mb-1" style="color: #925c04;">Ciri Khusus Rahasia dari Penemu Barang:</div>
            <div class="small" style="color: #633f00;"><?= e($report['private_details']) ?></div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Claimant Info & Message -->
    <div class="card mb-4">
      <div class="card-header">
        2. Identitas &amp; Penjelasan Pemohon
      </div>
      <div class="card-body p-3">
        <div class="bg-light p-3 rounded mb-3 small">
          <div class="row g-2">
            <div class="col-sm-6"><strong>Nama:</strong> <?= e($claim['claimant_name']) ?></div>
            <div class="col-sm-6"><strong>Email:</strong> <?= e($claim['claimant_email']) ?></div>
            <div class="col-sm-6"><strong>Kontak:</strong> <?= e($claim['claimant_phone'] ?: '-') ?></div>
            <div class="col-sm-6"><strong>Waktu Klaim:</strong> <?= format_datetime($claim['created_at']) ?></div>
          </div>
        </div>

        <h6 class="fw-bold mb-2 small text-secondary">Penjelasan Ciri Barang dari Pemohon:</h6>
        <div class="p-3 bg-white border rounded small text-dark" style="white-space: pre-line; line-height: 1.6;">
          <?= e($claim['claim_message']) ?>
        </div>
      </div>
    </div>

    <!-- Evidence Documents -->
    <div class="card mb-4">
      <div class="card-header">
        3. Lampiran Dokumen Bukti
      </div>
      <div class="card-body p-3">
        <?php if (!empty($evidences)): ?>
          <div class="list-group list-group-flush small">
            <?php foreach ($evidences as $ev): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                <div>
                  <div class="fw-bold text-dark"><?= e($ev['original_name']) ?></div>
                  <div class="text-secondary small"><?= number_format($ev['size_bytes'] / 1024, 1) ?> KB &bull; <?= e($ev['mime_type']) ?></div>
                </div>
                <a href="<?= asset($ev['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                  Buka Berkas &nearr;
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-secondary small mb-0">Pemohon tidak melampirkan berkas dokumen digital tambahan.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Column: Verification Action Form -->
  <div class="col-12 col-lg-5">
    <div class="card sticky-top" style="top: 80px;">
      <div class="card-header bg-white">
        Keputusan Administrator
      </div>
      <div class="card-body p-4">
        <?php if ($claim['status'] === 'pending'): ?>
          <p class="text-secondary small mb-3">
            Bandingkan penjelasan rahasia pelapor dengan ciri fisik barang temuan. Persetujuan akan mengubah status barang menjadi <strong>Dikembalikan</strong>.
          </p>

          <!-- Approve Form -->
          <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Setujui klaim ini dan serahkan barang kepada pemohon?');" class="mb-4 pb-4 border-bottom">
            <?= csrf_field() ?>
            <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
            <input type="hidden" name="action" value="approve">

            <div class="mb-3">
              <label class="form-label small fw-semibold text-secondary">Catatan Persetujuan (Opsional)</label>
              <textarea name="note" rows="2" class="form-control form-control-sm" placeholder="Misal: Bukti STNK cocok dengan fisik barang di pos satpam..."></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100 fw-semibold text-white">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><polyline points="20 6 9 17 4 12"></polyline></svg>
              Setujui Klaim & Serahkan Barang
            </button>
          </form>

          <!-- Reject Form -->
          <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Tolak pengajuan klaim ini?');">
            <?= csrf_field() ?>
            <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
            <input type="hidden" name="action" value="reject">

            <div class="mb-3">
              <label class="form-label small fw-semibold text-danger">Alasan Penolakan (Wajib Diisi) *</label>
              <textarea name="note" rows="2" class="form-control form-control-sm" placeholder="Jelaskan alasan mengapa klaim tidak dapat diterima..." required></textarea>
            </div>

            <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
              Tolak Pengajuan Klaim
            </button>
          </form>
        <?php else: ?>
          <div class="p-3 bg-light rounded border text-center">
            <h6 class="fw-bold mb-1">Klaim Selesai Diproses</h6>
            <div class="mb-2">Status: <?= status_badge($claim['status']) ?></div>
            <?php if (!empty($claim['review_note'])): ?>
              <div class="small text-secondary text-start border-top pt-2 mt-2">
                <strong>Catatan Admin:</strong><br>
                <?= e($claim['review_note']) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
