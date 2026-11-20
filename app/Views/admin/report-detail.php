<div class="mb-3">
  <a href="<?= url('/admin/reports.php') ?>" class="text-decoration-none text-secondary small">&larr; Kembali ke Daftar Seluruh Laporan</a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="h4 fw-bold text-dark mb-1">Moderasi Laporan #<?= e($report['reference_code']) ?></h1>
    <p class="text-secondary small mb-0"><?= e($report['title']) ?></p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <span class="badge <?= $report['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
      <?= strtoupper($report['report_type']) ?>
    </span>
    <?= status_badge($report['status']) ?>
  </div>
</div>

<div class="row g-4">
  <!-- Left Column: Report Details & Private Details -->
  <div class="col-12 col-lg-7">
    <div class="card mb-4">
      <div class="card-header">
        Detail Informasi Laporan
      </div>
      <div class="card-body p-3">
        <h5 class="fw-bold text-dark mb-2"><?= e($report['title']) ?></h5>
        <p class="text-secondary small mb-4" style="line-height: 1.6; white-space: pre-line;">
          <?= e($report['description']) ?>
        </p>

        <div class="bg-light p-3 rounded mb-3 small">
          <div class="row g-2">
            <div class="col-sm-6"><strong class="text-dark">Kategori:</strong> <?= e($report['category_name']) ?></div>
            <div class="col-sm-6"><strong class="text-dark">Lokasi:</strong> <?= e($report['location_name']) ?> (<?= e($report['location_building']) ?>)</div>
            <div class="col-sm-6"><strong class="text-dark">Tanggal:</strong> <?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></div>
            <div class="col-sm-6"><strong class="text-dark">Warna / Merek:</strong> <?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></div>
            <div class="col-sm-6"><strong class="text-dark">Pelapor:</strong> <?= e($report['author_name']) ?></div>
            <div class="col-sm-6"><strong class="text-dark">Email Kontak:</strong> <?= e($report['author_email']) ?></div>
          </div>
        </div>

        <!-- Secret / Private Details -->
        <div class="secret-details-box mb-3">
          <div class="fw-bold small mb-1" style="color: #925c04;">Ciri Khusus Rahasia dari Pelapor:</div>
          <div class="small" style="color: #633f00; line-height: 1.5;">
            <?= e($report['private_details'] ?: 'Pelapor tidak menyertakan ciri rahasia khusus.') ?>
          </div>
        </div>

        <!-- Evidence Images -->
        <?php if (!empty($report['images'])): ?>
          <div class="mt-3">
            <h6 class="fw-bold small text-dark mb-2">Foto Lampiran Barang:</h6>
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
    <div class="card mb-4 sticky-top" style="top: 80px;">
      <div class="card-header">
        Perbarui Status Operasional
      </div>
      <div class="card-body p-3">
        <form action="<?= url('/admin/report-status.php') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $report['id'] ?>">

          <div class="mb-3">
            <label class="form-label small fw-semibold text-dark" for="mod-status">Status Baru</label>
            <select id="mod-status" name="status" class="form-select form-select-sm" required>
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
            <label class="form-label small fw-semibold text-dark" for="mod-note">Catatan Pembaruan (Log Audit)</label>
            <textarea id="mod-note" name="note" class="form-control form-control-sm" placeholder="Tuliskan alasan perubahan status..." required rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold py-2">
            Terapkan Perubahan Status
          </button>
        </form>
      </div>
    </div>

    <!-- Connected Claims -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Klaim Terkait Barang Ini</span>
        <span class="badge bg-secondary rounded-pill"><?= count($claims) ?></span>
      </div>
      <div class="card-body p-3">
        <?php if (!empty($claims)): ?>
          <div class="list-group list-group-flush small">
            <?php foreach ($claims as $c): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                <div>
                  <div class="fw-bold text-dark"><?= e($c['claimant_name']) ?></div>
                  <div class="text-secondary small"><?= format_datetime($c['created_at']) ?></div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                  <?= status_badge($c['status']) ?>
                  <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.78rem;">
                    Tinjau
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-secondary small mb-0">Belum ada pengajuan klaim untuk barang ini.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
