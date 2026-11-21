<div class="mb-3">
  <a href="<?= url('/admin/reports.php') ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
    &larr; Kembali ke Daftar Laporan
  </a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h3 fw-bold text-dark font-display mb-1">Moderasi Laporan #<?= e($report['reference_code']) ?></h1>
    <p class="text-muted small mb-0"><?= e($report['title']) ?></p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <span class="badge-tag <?= $report['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
      <?= strtoupper($report['report_type']) ?>
    </span>
    <span class="status-chip chip-<?= e($report['status']) ?>">
      <?= e(str_replace('_', ' ', $report['status'])) ?>
    </span>
  </div>
</div>

<div class="row g-4">
  <!-- Left Column: Report Details & Private Details -->
  <div class="col-12 col-lg-7">
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Detail Informasi Laporan</h2>
      </div>
      <div class="p-4">
        <h3 class="h5 fw-bold text-dark font-display mb-2"><?= e($report['title']) ?></h3>
        <p class="text-muted small mb-4" style="line-height: 1.6; white-space: pre-line;">
          <?= e($report['description']) ?>
        </p>

        <div class="surface-card p-3 mb-3" style="background: var(--tt-surface-muted);">
          <div class="row g-2 small">
            <div class="col-sm-6"><strong class="text-dark">Kategori:</strong> <?= e($report['category_name']) ?></div>
            <div class="col-sm-6"><strong class="text-dark">Lokasi:</strong> <?= e($report['location_name']) ?> (<?= e($report['location_building']) ?>)</div>
            <div class="col-sm-6"><strong class="text-dark">Tanggal:</strong> <span class="font-mono"><?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></span></div>
            <div class="col-sm-6"><strong class="text-dark">Warna / Merek:</strong> <?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></div>
            <div class="col-sm-6"><strong class="text-dark">Pelapor:</strong> <?= e($report['author_name']) ?></div>
            <div class="col-sm-6"><strong class="text-dark">Email Kontak:</strong> <?= e($report['author_email']) ?></div>
          </div>
        </div>

        <!-- Secret / Private Details -->
        <div class="secret-box-modern mb-3">
          <div class="secret-box-header">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <span>Ciri Khusus Rahasia dari Pelapor:</span>
          </div>
          <div class="secret-box-body">
            <?= e($report['private_details'] ?: 'Pelapor tidak menyertakan ciri rahasia khusus.') ?>
          </div>
        </div>

        <!-- Evidence Images -->
        <?php if (!empty($report['images'])): ?>
          <div class="mt-3">
            <h4 class="fw-bold font-display small text-dark mb-2">Foto Lampiran Barang:</h4>
            <div class="d-flex gap-2 flex-wrap">
              <?php foreach ($report['images'] as $img): ?>
                <a href="<?= asset($img['image_path']) ?>" target="_blank" class="d-inline-block">
                  <img src="<?= asset($img['image_path']) ?>" alt="Foto Bukti" class="rounded border" style="width: 100px; height: 75px; object-fit: cover;">
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Column: Status Moderation & Connected Claims -->
  <div class="col-12 col-lg-5">
    <!-- Status Update Form -->
    <div class="surface-card mb-4 sticky-top" style="top: 80px;">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Perbarui Status Operasional</h2>
      </div>
      <div class="p-4">
        <form action="<?= url('/admin/report-status.php') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $report['id'] ?>">

          <div class="mb-3">
            <label class="form-label-modern" for="mod-status">Status Baru</label>
            <select id="mod-status" name="status" class="form-select-modern" required>
              <option value="published" <?= $report['status'] === 'published' ? 'selected' : '' ?>>published (Terbit di Katalog)</option>
              <option value="pending_review" <?= $report['status'] === 'pending_review' ? 'selected' : '' ?>>pending_review (Perlu Moderasi)</option>
              <option value="claim_pending" <?= $report['status'] === 'claim_pending' ? 'selected' : '' ?>>claim_pending (Sedang Dalam Klaim)</option>
              <option value="returned" <?= $report['status'] === 'returned' ? 'selected' : '' ?>>returned (Sudah Dikembalikan)</option>
              <option value="resolved" <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>resolved (Selesai)</option>
              <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : '' ?>>rejected (Ditolak / Laporan Palsu)</option>
              <option value="archived" <?= $report['status'] === 'archived' ? 'selected' : '' ?>>archived (Diarsipkan)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="mod-note">Catatan Pembaruan (Log Audit)</label>
            <textarea id="mod-note" name="note" class="form-control-modern" placeholder="Tuliskan alasan perubahan status..." required rows="3"></textarea>
          </div>

          <button type="submit" class="btn-tactile btn-tactile-primary w-100 justify-content-center py-2">
            Terapkan Perubahan Status
          </button>
        </form>
      </div>
    </div>

    <!-- Connected Claims -->
    <div class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Klaim Terkait Barang Ini</h2>
        <span class="badge bg-light text-muted border font-mono" style="font-size: 0.72rem;"><?= count($claims) ?></span>
      </div>
      <div class="p-3">
        <?php if (!empty($claims)): ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($claims as $c): ?>
              <div class="d-flex justify-content-between align-items-center p-2 rounded border" style="background: var(--tt-surface-muted); border-color: var(--tt-border) !important;">
                <div>
                  <div class="fw-bold text-dark font-display small"><?= e($c['claimant_name']) ?></div>
                  <div class="text-muted font-mono" style="font-size: 0.72rem;"><?= format_datetime($c['created_at']) ?></div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                  <span class="status-chip chip-<?= e($c['status']) ?>" style="font-size: 0.68rem;">
                    <?= e($c['status']) ?>
                  </span>
                  <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
                    Tinjau &rarr;
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-muted small mb-0">Belum ada pengajuan klaim untuk barang ini.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
