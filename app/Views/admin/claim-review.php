<div class="mb-3">
  <a href="<?= url('/admin/claims.php') ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
    &larr; Kembali ke Daftar Klaim
  </a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Verifikasi Bukti Klaim #<?= $claim['id'] ?></h1>
    <p class="text-muted small mb-0">Bandingkan ciri khusus barang temuan dengan penjelasan dan bukti sah yang diajukan pemohon.</p>
  </div>
  <div>
    <span class="status-chip chip-<?= e($claim['status']) ?>">
      <?= e(str_replace('_', ' ', $claim['status'])) ?>
    </span>
  </div>
</div>

<div class="row g-4">
  <!-- Left Column: Comparison Cards -->
  <div class="col-12 col-lg-7">
    <!-- Physical Item Card -->
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">1. Fisik Barang Temuan di Kampus</h2>
      </div>
      <div class="p-3">
        <div class="d-flex gap-3 align-items-start mb-3">
          <img src="<?= asset($report['primary_image']) ?>" alt="Barang" style="width: 110px; height: 80px; object-fit: cover; border-radius: 10px; border: 1px solid var(--tt-border);">
          <div>
            <span class="font-mono text-muted small">#<?= e($report['reference_code']) ?></span>
            <h3 class="h6 fw-bold text-dark font-display mb-1"><?= e($report['title']) ?></h3>
            <div class="text-muted small">
              Lokasi Ditemukan: <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
            </div>
          </div>
        </div>

        <?php if (!empty($report['private_details'])): ?>
          <div class="secret-box-modern">
            <div class="secret-box-header">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
              <span>Ciri Khusus Rahasia dari Penemu Barang:</span>
            </div>
            <div class="secret-box-body">
              <?= e($report['private_details']) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Claimant Info & Claim Message -->
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">2. Identitas &amp; Pembuktian Pemohon</h2>
      </div>
      <div class="p-3">
        <div class="surface-card p-3 mb-3" style="background: var(--tt-surface-muted);">
          <div class="row g-2 small">
            <div class="col-sm-6"><strong class="text-dark">Nama Pemohon:</strong> <?= e($claim['claimant_name']) ?></div>
            <div class="col-sm-6"><strong class="text-dark">Email:</strong> <?= e($claim['claimant_email']) ?></div>
            <div class="col-sm-6"><strong class="text-dark">Kontak:</strong> <?= e($claim['claimant_phone'] ?: '-') ?></div>
            <div class="col-sm-6"><strong class="text-dark">Waktu Klaim:</strong> <span class="font-mono"><?= format_datetime($claim['created_at']) ?></span></div>
          </div>
        </div>

        <h4 class="fw-bold font-display small text-dark mb-2">Penjelasan Ciri Barang dari Pemohon:</h4>
        <div class="p-3 bg-white border rounded small text-dark" style="white-space: pre-line; line-height: 1.6; border-color: var(--tt-border) !important;">
          <?= e($claim['claim_message']) ?>
        </div>
      </div>
    </div>

    <!-- Evidence Documents -->
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">3. Lampiran Dokumen Bukti Tambahan</h2>
      </div>
      <div class="p-3">
        <?php if (!empty($evidences)): ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($evidences as $ev): ?>
              <div class="d-flex justify-content-between align-items-center p-2 rounded border" style="background: var(--tt-surface-muted); border-color: var(--tt-border) !important;">
                <div>
                  <div class="fw-bold text-dark font-display small"><?= e($ev['original_name']) ?></div>
                  <div class="text-muted font-mono" style="font-size: 0.72rem;"><?= number_format($ev['size_bytes'] / 1024, 1) ?> KB &bull; <?= e($ev['mime_type']) ?></div>
                </div>
                <a href="<?= asset($ev['file_path']) ?>" target="_blank" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
                  Buka Berkas &nearr;
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-muted small mb-0">Pemohon tidak melampirkan berkas dokumen digital tambahan.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Column: Verification Action Form -->
  <div class="col-12 col-lg-5">
    <div class="surface-card sticky-top" style="top: 80px;">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Keputusan Administrator</h2>
      </div>
      <div class="p-4">
        <?php if ($claim['status'] === 'pending'): ?>
          <p class="text-muted small mb-3">
            Persetujuan klaim akan mengeksekusi <strong>transaksi atomik</strong> di database: menandai barang temuan sebagai <em>returned</em> dan menolak klaim lain yang bersaing secara otomatis.
          </p>

          <!-- Approve Form -->
          <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Setujui klaim ini dan serahkan barang kepada pemohon sah?');" class="mb-4 pb-4 border-bottom">
            <?= csrf_field() ?>
            <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
            <input type="hidden" name="action" value="approve">

            <div class="mb-3">
              <label class="form-label-modern">Catatan Persetujuan (Disimpan ke Log Audit)</label>
              <textarea name="note" rows="2" class="form-control-modern" placeholder="Misal: Ciri stiker dan nomor seri diverifikasi cocok dengan fisik barang di pos satpam..."></textarea>
            </div>

            <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center py-2">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
              Setujui Klaim &amp; Serahkan Barang
            </button>
          </form>

          <!-- Reject Form -->
          <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Tolak pengajuan klaim ini?');">
            <?= csrf_field() ?>
            <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
            <input type="hidden" name="action" value="reject">

            <div class="mb-3">
              <label class="form-label-modern" style="color: var(--tt-lost-accent);">Alasan Penolakan (Wajib Diisi) *</label>
              <textarea name="note" rows="2" class="form-control-modern" placeholder="Jelaskan alasan mengapa klaim tidak dapat diverifikasi..." required></textarea>
            </div>

            <button type="submit" class="btn-tactile w-100 justify-content-center py-2" style="background: #fff5f5; color: #b63a18; border-color: #f9d3c5;">
              Tolak Pengajuan Klaim
            </button>
          </form>
        <?php else: ?>
          <div class="p-3 text-center surface-card" style="background: var(--tt-surface-muted);">
            <h3 class="h6 fw-bold mb-1 font-display">Klaim Selesai Diproses</h3>
            <div class="mb-2">
              <span class="status-chip chip-<?= e($claim['status']) ?>">
                <?= e(str_replace('_', ' ', $claim['status'])) ?>
              </span>
            </div>
            <?php if (!empty($claim['review_note'])): ?>
              <div class="small text-muted text-start border-top pt-2 mt-2">
                <strong class="text-dark">Catatan Admin:</strong><br>
                <?= e($claim['review_note']) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
