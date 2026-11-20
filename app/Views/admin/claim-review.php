<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--color-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('/admin/claims.php') ?>">&larr; Kembali ke Daftar Klaim</a>
  </div>
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Panel Keputusan Verifikasi</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Verifikasi Klaim #<?= $claim['id'] ?></h1>
</div>

<div style="display: grid; grid-template-columns: 1.15fr 0.95fr; gap: 2rem; margin-bottom: 2rem;">
  <!-- Left Column: Comparison & Evidence -->
  <div>
    <!-- Item Info -->
    <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 0.75rem;">1. Data Fisik Barang Temuan di Kampus</h3>
      <div style="display: flex; gap: 1rem; align-items: flex-start;">
        <img src="<?= asset($report['primary_image']) ?>" alt="Barang" style="width: 100px; height: 75px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
        <div style="font-size: 0.88rem;">
          <div style="font-family: var(--font-mono); font-size: 0.75rem; color: var(--color-muted);">#<?= e($report['reference_code']) ?></div>
          <h4 style="font-size: 1.05rem; margin: 0.2rem 0;"><?= e($report['title']) ?></h4>
          <div style="color: var(--color-ink-light);">
            Lokasi: <strong><?= e($report['location_name']) ?></strong> &bull; Ditemukan: <strong><?= format_date($report['event_date']) ?></strong>
          </div>
        </div>
      </div>

      <?php if (!empty($report['private_details'])): ?>
        <div style="margin-top: 1rem; background: #fff8e1; border: 1px solid #ffe082; padding: 0.85rem; border-radius: var(--radius-sm); font-size: 0.85rem;">
          <strong>Ciri Rahasia Tercatat oleh Penemu:</strong><br>
          <?= e($report['private_details']) ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Claimant & Message -->
    <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 0.75rem;">2. Penjelasan & Identitas Pemohon Klaim</h3>
      <div style="background: var(--color-paper); padding: 0.85rem; border-radius: var(--radius-sm); font-size: 0.85rem; margin-bottom: 1rem;">
        <div><strong>Nama Mahasiswa:</strong> <?= e($claim['claimant_name']) ?></div>
        <div><strong>Email Kampus:</strong> <?= e($claim['claimant_email']) ?></div>
        <div><strong>Nomor WhatsApp:</strong> <?= e($claim['claimant_phone'] ?: '-') ?></div>
        <div><strong>Waktu Pengajuan:</strong> <?= format_datetime($claim['created_at']) ?></div>
      </div>

      <div style="font-size: 0.9rem; line-height: 1.6; color: var(--color-ink);">
        <strong style="display: block; margin-bottom: 0.35rem;">Penjelasan Kepemilikan yang Diajukan:</strong>
        <div style="padding: 1rem; background: var(--color-surface); border: 1px solid var(--color-border-subtle); border-radius: var(--radius-sm); white-space: pre-line;">
          <?= e($claim['claim_message']) ?>
        </div>
      </div>
    </div>

    <!-- Supporting Evidence -->
    <div class="card" style="padding: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 0.75rem;">3. Berkas Bukti Kepemilikan Fisik / Dokumen</h3>
      <?php if (!empty($evidences)): ?>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
          <?php foreach ($evidences as $ev): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: var(--color-paper); border-radius: var(--radius-sm);">
              <div>
                <strong><?= e($ev['original_name']) ?></strong>
                <div style="font-size: 0.75rem; color: var(--color-muted);"><?= number_format($ev['size_bytes'] / 1024, 1) ?> KB &bull; <?= e($ev['mime_type']) ?></div>
              </div>
              <a href="<?= asset($ev['file_path']) ?>" target="_blank" class="btn btn-secondary btn-sm">Lihat / Buka Berkas &nearr;</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p style="font-size: 0.85rem; color: var(--color-muted);">Pemohon tidak melampirkan berkas dokumen digital tambahan.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right Column: Verification Action Form -->
  <div>
    <div class="card" style="padding: 1.75rem; position: sticky; top: calc(var(--header-height) + 1rem);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <h3 style="font-size: 1.2rem;">Keputusan Administrator</h3>
        <?= status_badge($claim['status']) ?>
      </div>

      <?php if ($claim['status'] === 'pending'): ?>
        <p style="font-size: 0.85rem; color: var(--color-ink-light); margin-bottom: 1.5rem; line-height: 1.5;">
          Periksa apakah bukti dan ciri fisik yang disebutkan oleh pemohon cocok dengan barang temuan. Keputusan ini akan dieksekusi dalam transaksi database terpadu.
        </p>

        <!-- Approve Form -->
        <form action="<?= url('/admin/claim-verify.php') ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI klaim ini? Status barang akan otomatis dialihkan menjadi Dikembalikan.');" style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--color-border-subtle);">
          <?= csrf_field() ?>
          <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">
          <input type="hidden" name="action" value="approve">

          <div class="form-group">
            <label class="form-label">Catatan Persetujuan (Opsional)</label>
            <textarea name="note" class="form-control" placeholder="Misal: Bukti STNK dan remote motor cocok dengan fisik barang di pos keamanan..." style="min-height: 80px;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%;">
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
            <label class="form-label" style="color: #c5221f;">Alasan Penolakan (Wajib Diisi) *</label>
            <textarea name="note" class="form-control" placeholder="Jelaskan alasan mengapa klaim tidak dapat diterima..." required style="min-height: 80px;"></textarea>
          </div>

          <button type="submit" class="btn btn-danger" style="width: 100%;">
            Tolak Pengajuan Klaim
          </button>
        </form>
      <?php else: ?>
        <div style="background: var(--color-paper); padding: 1.25rem; border-radius: var(--radius-sm); font-size: 0.88rem;">
          <div style="font-weight: 700; margin-bottom: 0.35rem;">Klaim telah selesai diproses</div>
          <div>Diverifikasi oleh: <strong><?= e($claim['reviewer_name'] ?? 'Administrator') ?></strong></div>
          <div>Pada waktu: <strong><?= format_datetime($claim['reviewed_at']) ?></strong></div>
          <div style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--color-border-subtle);">
            <strong>Catatan Keputusan:</strong><br>
            <?= e($claim['review_note'] ?: '-') ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
