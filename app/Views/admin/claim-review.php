<?php
$competingCount = (int)($competingPendingCount ?? 0);
$isActiveReviewable = in_array($claim['status'] ?? '', ['pending', 'handover_pending'], true);
?>

<div class="page-header-actions">
  <div>
    <a href="<?= url('/admin/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm mb-2">
      &larr; Kembali ke Daftar Serah Terima
    </a>
    <h1 class="h3 fw-bold font-display mb-1">Moderasi Pengajuan #<?= (int)$claim['id'] ?></h1>
    <p class="tt-muted small mb-0">Serah terima berjalan langsung antar mahasiswa; Admin tetap dapat meninjau atau membantu penyelesaian bila dibutuhkan.</p>
  </div>
  <div>
    <?= status_badge((string)$claim['status']) ?>
  </div>
</div>

<?php if ($isActiveReviewable && $competingCount > 0): ?>
  <div class="callout-box callout-box--warning mb-4" role="status">
    <div class="small">
      <strong>Perhatian Klaim Bersaing:</strong> Terdapat <strong><?= $competingCount ?> pengajuan aktif bersaing</strong> lainnya pada barang ini. Menyelesaikan pengajuan ini akan otomatis menolak pengajuan bersaing lainnya dan memberi notifikasi kepada masing-masing mahasiswa.
    </div>
  </div>
<?php endif; ?>

<div class="claim-review-grid mb-4">
  <!-- Left Column: Comparison Evidence Cards -->
  <div>
    <section class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">1. Fisik Barang Temuan di Kampus</h2>
      </div>
      <div class="surface-card-body">
        <div class="d-flex gap-3 align-items-start mb-3 flex-wrap">
          <img src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" class="admin-thumb">
          <div>
            <span class="item-card-ref">#<?= e($report['reference_code']) ?></span>
            <h3 class="h6 fw-bold font-display mb-1">
              <a href="<?= url('/admin/report-detail.php?id=' . (int)$report['id']) ?>" class="item-card-title-link">
                <?= e($report['title']) ?>
              </a>
            </h3>
            <div class="tt-muted small">
              Lokasi Ditemukan: <strong><?= e($report['location_name']) ?></strong> &bull; <?= format_date($report['event_date']) ?>
            </div>
          </div>
        </div>

        <?php if (!empty($report['private_details'])): ?>
          <div class="secret-box-modern">
            <div class="secret-box-header">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
              <span>Ciri Khusus Rahasia dari Penemu Barang</span>
            </div>
            <div class="secret-box-body">
              <?= nl2br(e($report['private_details'])) ?>
            </div>
          </div>
        <?php else: ?>
          <div class="callout-box callout-box--muted small mb-0">
            Penemu barang tidak mencantumkan catatan ciri rahasia tambahan.
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">2. Identitas &amp; Pembuktian Pemohon</h2>
      </div>
      <div class="surface-card-body">
        <div class="admin-inset-card mb-3">
          <div class="admin-detail-meta small">
            <div><strong class="d-block">Nama Pemohon</strong><?= e($claim['claimant_name']) ?></div>
            <div><strong class="d-block">Email</strong><?= e($claim['claimant_email']) ?></div>
            <div><strong class="d-block">Kontak</strong><?= e($claim['claimant_phone'] ?: '-') ?></div>
            <div><strong class="d-block">Waktu Klaim</strong><span class="font-mono"><?= format_datetime($claim['created_at']) ?></span></div>
          </div>
        </div>

        <h3 class="h6 fw-bold font-display mb-2">Penjelasan Ciri Barang dari Pemohon</h3>
        <div class="admin-inset-card tt-prose">
          <?= nl2br(e($claim['claim_message'])) ?>
        </div>

        <?php if (!empty($relatedLostReport)): ?>
          <div class="callout-box callout-box--info mt-3 mb-0">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
              <div>
                <div class="fw-bold font-display small mb-1">Laporan Kehilangan Tertaut</div>
                <a href="<?= url('/admin/report-detail.php?id=' . (int)$relatedLostReport['id']) ?>" class="fw-bold item-card-title-link">
                  #<?= e($relatedLostReport['reference_code']) ?> &ndash; <?= e($relatedLostReport['title']) ?>
                </a>
                <div class="small mt-1">
                  Hilang di <?= e($relatedLostReport['location_name']) ?> &bull; <?= format_date($relatedLostReport['event_date']) ?>
                </div>
                <?php if (!empty($relatedLostReport['private_details'])): ?>
                  <div class="small mt-1">
                    <strong>Catatan Rahasia Laporan Hilang:</strong> <?= e($relatedLostReport['private_details']) ?>
                  </div>
                <?php endif; ?>
              </div>
              <?= status_badge((string)$relatedLostReport['status']) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="surface-card">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">3. Lampiran Dokumen Bukti Tambahan</h2>
        <span class="badge-tag badge-neutral font-mono"><?= count($evidences) ?> Berkas</span>
      </div>
      <div class="surface-card-body">
        <?php if (!empty($evidences)): ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($evidences as $ev): ?>
              <div class="admin-inset-card admin-evidence-row justify-content-between">
                <div class="d-flex align-items-center gap-3">
                  <?php if (str_starts_with((string)($ev['mime_type'] ?? ''), 'image/')): ?>
                    <img src="<?= asset($ev['file_path']) ?>" alt="Bukti <?= e($ev['original_name']) ?>" class="admin-thumb">
                  <?php endif; ?>
                  <div>
                    <div class="fw-bold font-display small"><?= e($ev['original_name']) ?></div>
                    <div class="notif-meta"><?= number_format(((int)$ev['size_bytes']) / 1024, 1) ?> KB &bull; <?= e($ev['mime_type']) ?></div>
                  </div>
                </div>
                <a href="<?= asset($ev['file_path']) ?>" target="_blank" rel="noopener" class="btn-tt btn-tt-secondary btn-tt-sm">
                  Buka Berkas &nearr;
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="tt-muted small mb-0">Pemohon tidak melampirkan berkas dokumen digital tambahan.</p>
        <?php endif; ?>
      </div>
    </section>
  </div>

  <!-- Right Column: Optional Admin Moderation Panel -->
  <div class="admin-sticky-aside">
    <section class="surface-card">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Moderasi Opsional Admin</h2>
      </div>
      <div class="surface-card-body">
        <div class="handover-confirm-strip mb-3">
          <span class="handover-confirm-badge <?= !empty($claim['reporter_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
            Pelapor: <?= !empty($claim['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
          </span>
          <span class="handover-confirm-badge <?= !empty($claim['claimant_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
            Pasangan: <?= !empty($claim['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
          </span>
        </div>

        <?php if ($isActiveReviewable): ?>
          <p class="tt-muted small mb-3">
            Dalam alur standar, pelapor &amp; mahasiswa pasangan memverifikasi serah terima secara mandiri. Tombol ini opsional jika admin perlu membantu penyelesaian kasus secara langsung.
          </p>

          <form
            action="<?= url('/admin/claim-verify.php') ?>"
            method="POST"
            class="mb-4 pb-4 border-bottom"
            data-confirm="Selesaikan pengajuan #<?= (int)$claim['id'] ?> dan tandai laporan terkait selesai?"
            data-confirm-title="Selesaikan Serah Terima"
            data-confirm-ok="Ya, Selesaikan"
          >
            <?= csrf_field() ?>
            <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
            <input type="hidden" name="action" value="approve">

            <div class="mb-3">
              <label class="form-label-modern" for="claim-approve-note">Catatan Penyelesaian (Opsional)</label>
              <textarea id="claim-approve-note" name="note" rows="2" class="form-control-modern" placeholder="Misal: Ciri khusus cocok saat verifikasi serah terima antar mahasiswa..."></textarea>
            </div>

            <button type="submit" class="btn-tt btn-tt-primary w-100">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
              Selesaikan Pengajuan Ini
            </button>
          </form>

          <form
            action="<?= url('/admin/claim-verify.php') ?>"
            method="POST"
            data-confirm="Tolak pengajuan #<?= (int)$claim['id'] ?>? Alasan penolakan akan dikirimkan ke mahasiswa pengaju."
            data-confirm-title="Tolak Pengajuan"
            data-confirm-ok="Ya, Tolak"
            data-confirm-variant="danger"
          >
            <?= csrf_field() ?>
            <input type="hidden" name="claim_id" value="<?= (int)$claim['id'] ?>">
            <input type="hidden" name="action" value="reject">

            <div class="mb-3">
              <label class="form-label-modern tt-lost-text" for="claim-reject-note">Alasan Penolakan (Wajib Diisi) *</label>
              <textarea id="claim-reject-note" name="note" rows="2" class="form-control-modern" placeholder="Jelaskan alasan penolakan pengajuan..." required></textarea>
            </div>

            <button type="submit" class="btn-tt btn-tt-danger w-100">
              Tolak Pengajuan
            </button>
          </form>
        <?php else: ?>
          <div class="admin-inset-card text-center">
            <h3 class="h6 fw-bold mb-2 font-display">Klaim Selesai Diproses</h3>
            <div class="mb-2">
              <?= status_badge((string)$claim['status']) ?>
            </div>
            <?php if (!empty($claim['review_note'])): ?>
              <div class="small tt-muted text-start border-top pt-2 mt-2">
                <strong>Catatan Admin:</strong><br>
                <?= nl2br(e($claim['review_note'])) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>
</div>
