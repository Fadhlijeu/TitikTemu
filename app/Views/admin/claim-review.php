<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--tt-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('/admin/claims.php') ?>" style="color: var(--tt-forest); text-decoration: none; font-weight: 600;">&larr; Kembali ke Daftar Klaim</a>
  </div>
  <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Panel Keputusan Verifikasi</span>
  <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Verifikasi Klaim #<?= $claim['id'] ?></h1>
</div>

<div class="claim-review-grid">
  <!-- Left Column: Comparison & Evidence -->
  <div>
    <!-- Item Info -->
    <div class="card reveal-fade-up" style="padding: 1.5rem; margin-bottom: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 0.85rem; color: var(--tt-ink);">1. Data Fisik Barang Temuan di Kampus</h3>
      <div style="display: flex; gap: 1rem; align-items: flex-start; flex-wrap: wrap;">
        <img src="<?= asset($report['primary_image']) ?>" alt="Barang" style="width: 104px; height: 78px; object-fit: cover; border-radius: var(--tt-radius-sm); border: 1px solid var(--tt-border);">
        <div style="font-size: 0.88rem; flex: 1; min-width: 200px;">
          <div style="font-family: var(--tt-font-mono); font-size: 0.75rem; color: var(--tt-muted);">#<?= e($report['reference_code']) ?></div>
          <h4 style="font-size: 1.1rem; margin: 0.2rem 0; color: var(--tt-ink);"><?= e($report['title']) ?></h4>
          <div style="color: var(--tt-ink-light);">
            Lokasi: <strong><?= e($report['location_name']) ?></strong> &bull; Ditemukan: <strong><?= format_date($report['event_date']) ?></strong>
          </div>
        </div>
      </div>

      <?php if (!empty($report['private_details'])): ?>
        <div class="secret-details-box" style="margin-top: 1rem; margin-bottom: 0;">
          <div style="font-weight: 700; color: #925c04; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.35rem;">
            Ciri Rahasia Tercatat oleh Penemu:
          </div>
          <div style="color: #633f00; font-size: 0.9rem; line-height: 1.5;">
            <?= e($report['private_details']) ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Claimant & Message -->
    <div class="card reveal-fade-up" style="padding: 1.5rem; margin-bottom: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 0.85rem; color: var(--tt-ink);">2. Penjelasan & Identitas Pemohon Klaim</h3>
      <div style="background: var(--tt-bg); padding: 1rem; border-radius: var(--tt-radius-sm); font-size: 0.88rem; margin-bottom: 1.25rem; border: 1px solid var(--tt-border-subtle);">
        <div style="margin-bottom: 0.3rem;"><strong style="color: var(--tt-ink);">Nama Mahasiswa:</strong> <?= e($claim['claimant_name']) ?></div>
        <div style="margin-bottom: 0.3rem;"><strong style="color: var(--tt-ink);">Email Kampus:</strong> <?= e($claim['claimant_email']) ?></div>
        <div style="margin-bottom: 0.3rem;"><strong style="color: var(--tt-ink);">Nomor WhatsApp:</strong> <?= e($claim['claimant_phone'] ?: '-') ?></div>
        <div><strong style="color: var(--tt-ink);">Waktu Pengajuan:</strong> <?= format_datetime($claim['created_at']) ?></div>
      </div>

      <div style="font-size: 0.9rem; line-height: 1.6; color: var(--tt-ink);">
        <strong style="display: block; margin-bottom: 0.4rem; color: var(--tt-ink);">Penjelasan Kepemilikan yang Diajukan:</strong>
        <div style="padding: 1.15rem; background: var(--tt-surface); border: 1px solid var(--tt-border-subtle); border-radius: var(--tt-radius-sm); white-space: pre-line; color: var(--tt-ink-light);">
          <?= e($claim['claim_message']) ?>
        </div>
      </div>
    </div>

    <!-- Supporting Evidence -->
    <div class="card reveal-fade-up" style="padding: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 0.85rem; color: var(--tt-ink);">3. Berkas Bukti Kepemilikan Fisik / Dokumen</h3>
      <?php if (!empty($evidences)): ?>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
          <?php foreach ($evidences as $ev): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.85rem 1rem; background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px solid var(--tt-border-subtle); flex-wrap: wrap; gap: 0.5rem;">
              <div>
                <strong style="color: var(--tt-ink);"><?= e($ev['original_name']) ?></strong>
                <div style="font-size: 0.75rem; color: var(--tt-muted);"><?= number_format($ev['size_bytes'] / 1024, 1) ?> KB &bull; <?= e($ev['mime_type']) ?></div>
              </div>
              <a href="<?= asset($ev['file_path']) ?>" target="_blank" class="btn btn-secondary btn-sm">Lihat Berkas &nearr;</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p style="font-size: 0.88rem; color: var(--tt-muted); margin: 0;">Pemohon tidak melampirkan berkas dokumen digital tambahan.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right Column: Verification Action Form -->
  <div>
    <div class="card reveal-fade-up" style="padding: 1.75rem; position: sticky; top: calc(var(--tt-header-height) + 1.5rem);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <h3 style="font-size: 1.2rem; color: var(--tt-ink); margin: 0;">Keputusan Admin</h3>
        <?= status_badge($claim['status']) ?>
      </div>

      <?php if ($claim['status'] === 'pending'): ?>
        <p style="font-size: 0.88rem; color: var(--tt-ink-light); margin-bottom: 1.5rem; line-height: 1.5;">
          Periksa apakah bukti dan ciri fisik yang disebutkan oleh pemohon cocok dengan barang temuan. Keputusan ini akan dieksekusi dalam transaksi database terpadu.
        </p>

        <!-- Approve Form -->
        <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI klaim ini? Status barang akan otomatis dialihkan menjadi Dikembalikan.');" style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--tt-border-subtle);">
          <?= csrf_field() ?>
          <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
          <input type="hidden" name="action" value="approve">

          <div class="form-group">
            <label class="form-label" for="approve-note">Catatan Persetujuan (Opsional)</label>
            <textarea id="approve-note" name="note" class="form-control" placeholder="Misal: Bukti STNK dan remote motor cocok dengan fisik barang di pos keamanan..." style="min-height: 80px;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-block">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
            Setujui Klaim & Serahkan Barang
          </button>
        </form>

        <!-- Reject Form -->
        <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK klaim ini?');">
          <?= csrf_field() ?>
          <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
          <input type="hidden" name="action" value="reject">

          <div class="form-group">
            <label class="form-label" for="reject-note" style="color: #c5221f;">Alasan Penolakan (Wajib Diisi) *</label>
            <textarea id="reject-note" name="note" class="form-control" placeholder="Jelaskan alasan mengapa klaim tidak dapat diterima..." required style="min-height: 80px;"></textarea>
          </div>

          <button type="submit" class="btn btn-danger btn-block">
            Tolak Pengajuan Klaim
          </button>
        </form>
      <?php else: ?>
        <div style="background: var(--tt-bg); padding: 1.25rem; border-radius: var(--tt-radius-sm); font-size: 0.9rem; border: 1px solid var(--tt-border);">
          <div style="font-weight: 700; margin-bottom: 0.35rem; color: var(--tt-ink);">Klaim telah selesai diproses</div>
          <div style="color: var(--tt-ink-light); margin-bottom: 0.5rem;">Status keputusan: <?= status_badge($claim['status']) ?></div>
          <?php if (!empty($claim['review_note'])): ?>
            <div style="font-size: 0.85rem; color: var(--tt-muted);"><strong>Catatan:</strong> <?= e($claim['review_note']) ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
