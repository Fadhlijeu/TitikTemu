<div class="page-header-actions">
  <div>
    <a href="<?= url('/admin/reports.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm mb-2">
      &larr; Kembali ke Daftar Laporan
    </a>
    <h1 class="h3 fw-bold font-display mb-1">Moderasi Laporan #<?= e($report['reference_code']) ?></h1>
    <p class="tt-muted small mb-0"><?= e($report['title']) ?></p>
  </div>
  <div class="d-flex gap-2 align-items-center flex-wrap">
    <span class="badge-tag <?= $report['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
      <?= $report['report_type'] === 'lost' ? 'HILANG' : 'TEMUAN' ?>
    </span>
    <?= status_badge((string)$report['status']) ?>
  </div>
</div>

<div class="report-detail-admin-grid mb-4">
  <!-- Left Column: Details, Private Info, Images, Matches & History -->
  <div>
    <section class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Detail Informasi Laporan</h2>
        <a href="<?= url('/item.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-ghost btn-tt-sm" target="_blank" rel="noopener">Lihat Halaman Publik &nearr;</a>
      </div>
      <div class="surface-card-body">
        <h3 class="h5 fw-bold font-display mb-2"><?= e($report['title']) ?></h3>
        <p class="tt-muted mb-4 tt-prose"><?= nl2br(e($report['description'])) ?></p>

        <div class="admin-inset-card mb-3">
          <div class="admin-detail-meta small">
            <div><strong class="d-block">Kategori</strong><?= e($report['category_name']) ?></div>
            <div><strong class="d-block">Lokasi</strong><?= e($report['location_name']) ?> (<?= e($report['location_building']) ?>)</div>
            <div><strong class="d-block">Tanggal Kejadian</strong><span class="font-mono"><?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></span></div>
            <div><strong class="d-block">Warna / Merek</strong><?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></div>
            <div><strong class="d-block">Pelapor</strong><?= e($report['author_name']) ?></div>
            <div><strong class="d-block">Kontak Email</strong><?= e($report['author_email']) ?></div>
          </div>
        </div>

        <div class="secret-box-modern">
          <div class="secret-box-header">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <span>Ciri Khusus Rahasia dari Pelapor</span>
          </div>
          <div class="secret-box-body">
            <?= e($report['private_details'] ?: 'Pelapor tidak menyertakan ciri rahasia khusus.') ?>
          </div>
        </div>

        <?php if (!empty($report['images'])): ?>
          <div class="mt-3">
            <h4 class="fw-bold font-display small mb-2">Foto Lampiran Barang</h4>
            <div class="d-flex gap-2 flex-wrap">
              <?php foreach ($report['images'] as $idx => $img): ?>
                <a href="<?= asset($img['image_path']) ?>" target="_blank" rel="noopener">
                  <img src="<?= asset($img['image_path']) ?>" alt="Lampiran <?= $idx + 1 ?> <?= e($report['title']) ?>" class="admin-thumb">
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- Status Timeline -->
    <?php if (!empty($statusHistories)): ?>
      <section class="surface-card mb-4">
        <div class="surface-card-header">
          <h2 class="surface-card-title font-display">Audit Trail Status Laporan</h2>
        </div>
        <div class="surface-card-body">
          <ul class="status-timeline">
            <?php foreach ($statusHistories as $hist): ?>
              <li class="status-timeline-item">
                <span class="status-timeline-dot" aria-hidden="true"></span>
                <div class="flex-grow-1">
                  <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                      <span class="font-mono small tt-muted"><?= e($hist['old_status']) ?> &rarr;</span>
                      <span class="badge-tag badge-neutral"><?= e(status_label((string)$hist['new_status'])) ?></span>
                      <span class="status-timeline-title">oleh <?= e($hist['actor_name']) ?></span>
                    </div>
                    <span class="status-timeline-meta"><?= format_datetime($hist['created_at']) ?></span>
                  </div>
                  <?php if (!empty($hist['note'])): ?>
                    <div class="status-timeline-note"><?= e($hist['note']) ?></div>
                  <?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
    <?php endif; ?>

    <!-- Matching Candidates for Admin Cross-check -->
    <?php if (!empty($similarMatches)): ?>
      <section class="surface-card mb-4">
        <div class="surface-card-header">
          <h2 class="surface-card-title font-display">Rekomendasi Pencocokan</h2>
        </div>
        <div class="surface-card-body surface-card-body--well">
          <div class="match-card-list">
            <?php foreach ($similarMatches as $m): ?>
              <?php $mThumb = $m['primary_image'] ?? 'assets/images/placeholder.svg'; ?>
              <article class="match-card">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge-tag <?= $m['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                    <?= $m['report_type'] === 'lost' ? 'HILANG' : 'TEMUAN' ?>
                  </span>
                  <span class="match-score-pill">Skor <?= (int)$m['match_score'] ?></span>
                </div>
                <div class="match-card-main">
                  <a href="<?= url('/admin/report-detail.php?id=' . (int)$m['id']) ?>" class="match-card-thumb-link" aria-label="Foto <?= e($m['title']) ?>">
                    <?= picture_asset($mThumb, (string)$m['title'], 'match-card-thumb', ['decoding' => 'async']) ?>
                  </a>
                  <div class="match-card-info">
                    <a href="<?= url('/admin/report-detail.php?id=' . (int)$m['id']) ?>" class="fw-bold font-display item-card-title-link">
                      #<?= e($m['reference_code']) ?> &ndash; <?= e($m['title']) ?>
                    </a>
                    <div class="tt-muted small"><?= e($m['location_name']) ?> &bull; <?= format_date($m['event_date']) ?></div>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>
  </div>

  <!-- Right Column: Moderation Controls & Claims -->
  <div class="admin-sticky-aside">
    <section class="surface-card mb-4">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Perbarui Status Operasional</h2>
      </div>
      <div class="surface-card-body">
        <form action="<?= url('/admin/report-status.php') ?>" method="POST" class="mb-4 pb-4 border-bottom">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$report['id'] ?>">

          <div class="mb-3">
            <label class="form-label-modern" for="mod-status">Status Baru</label>
            <select id="mod-status" name="status" class="form-select-modern" required>
              <option value="published" <?= $report['status'] === 'published' ? 'selected' : '' ?>>published (Terbit di Katalog)</option>
              <option value="pending_review" <?= $report['status'] === 'pending_review' ? 'selected' : '' ?>>pending_review (Perlu Moderasi)</option>
              <option value="claim_pending" <?= $report['status'] === 'claim_pending' ? 'selected' : '' ?>>claim_pending (Sedang Dalam Klaim)</option>
              <option value="returned" <?= $report['status'] === 'returned' ? 'selected' : '' ?>>returned (Sudah Dikembalikan)</option>
              <option value="resolved" <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>resolved (Selesai)</option>
              <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : '' ?>>rejected (Ditolak / Tidak Layak)</option>
              <option value="archived" <?= $report['status'] === 'archived' ? 'selected' : '' ?>>archived (Diarsipkan)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label-modern" for="mod-note">Catatan Pembaruan (Log Audit) *</label>
            <textarea id="mod-note" name="note" class="form-control-modern" placeholder="Tuliskan alasan perubahan status..." required rows="3"></textarea>
          </div>

          <button type="submit" class="btn-tt btn-tt-primary w-100">
            Terapkan Perubahan Status
          </button>
        </form>

        <form
          action="<?= url('/report-delete.php') ?>"
          method="POST"
          data-confirm="Hapus laporan #<?= e($report['reference_code']) ?> secara permanen beserta seluruh klaim dan berkas lampiran terkait?"
          data-confirm-title="Hapus Laporan Permanen"
          data-confirm-ok="Ya, Hapus Permanen"
          data-confirm-variant="danger"
        >
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$report['id'] ?>">
          <button type="submit" class="btn-tt btn-tt-danger w-100 btn-tt-sm">
            Hapus Laporan Permanen
          </button>
        </form>
      </div>
    </section>

    <section class="surface-card">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">Klaim Terkait Barang Ini</h2>
        <span class="badge-tag badge-neutral font-mono"><?= count($claims) ?></span>
      </div>
      <div class="surface-card-body">
        <?php if (!empty($claims)): ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($claims as $c): ?>
              <div class="admin-inset-card d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div>
                  <div class="fw-bold font-display small"><?= e($c['claimant_name']) ?></div>
                  <div class="notif-meta"><?= format_datetime($c['created_at']) ?></div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                  <?= status_badge((string)$c['status']) ?>
                  <a href="<?= url('/admin/claim-review.php?id=' . (int)$c['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                    Tinjau &rarr;
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="tt-muted small mb-0">Belum ada pengajuan klaim untuk barang ini.</p>
        <?php endif; ?>
      </div>
    </section>
  </div>
</div>
