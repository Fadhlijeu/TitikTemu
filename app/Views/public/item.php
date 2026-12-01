<?php
$galleryImages = !empty($images) ? $images : ($report['images'] ?? []);
$primaryImg = $report['primary_image'] ?? 'assets/images/placeholder.svg';
$editableByOwner = !empty($isOwner) && !in_array($report['status'], ['claim_pending', 'returned', 'resolved'], true);
?>

<div class="page-header-actions">
  <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
    &larr; Kembali ke Katalog
  </a>

  <div class="d-flex align-items-center gap-2 flex-wrap">
    <?php if (!empty($similarMatches)): ?>
      <a href="#potensi-kecocokan" class="match-spotlight-jump">
        <span class="match-spotlight-dot" aria-hidden="true"></span>
        <?= count($similarMatches) ?> Potensi Kecocokan Sistem &darr;
      </a>
    <?php endif; ?>

    <?php if (!empty($isOwner) || \App\Core\Auth::isAdmin()): ?>
      <?php if ($editableByOwner || \App\Core\Auth::isAdmin()): ?>
        <a href="<?= url('/report-edit.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Edit Laporan</a>
      <?php endif; ?>
      <?php if (\App\Core\Auth::isAdmin()): ?>
        <a href="<?= url('/admin/report-detail.php?id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-primary btn-tt-sm">Moderasi Admin &rarr;</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<div class="item-detail-grid mb-5">
  <div class="item-detail-gallery">
    <div class="surface-card p-3 mb-0">
      <div class="item-gallery-main">
        <img
          src="<?= asset($primaryImg) ?>"
          alt="<?= e($report['title']) ?>"
          class="item-gallery-img"
          data-gallery-main
        >
      </div>

      <?php if (!empty($galleryImages) && count($galleryImages) > 1): ?>
        <div class="item-gallery-thumbs" role="group" aria-label="Galeri foto barang">
          <?php foreach ($galleryImages as $idx => $img): ?>
            <button
              type="button"
              class="item-gallery-thumb <?= $idx === 0 ? 'is-active' : '' ?>"
              data-gallery-thumb
              data-gallery-src="<?= asset($img['image_path']) ?>"
              aria-current="<?= $idx === 0 ? 'true' : 'false' ?>"
              aria-label="Lihat foto <?= $idx + 1 ?>"
            >
              <img src="<?= asset($img['image_path']) ?>" alt="Foto <?= $idx + 1 ?> <?= e($report['title']) ?>">
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($similarMatches)): ?>
    <section id="potensi-kecocokan" class="item-detail-matches match-spotlight-panel" aria-label="Rekomendasi laporan serupa">
      <div class="match-spotlight-head">
        <div>
          <span class="match-spotlight-kicker">Rekomendasi Pencocokan</span>
          <h2 class="h5 fw-bold font-display mb-1">Potensi Kecocokan Sistem</h2>
          <p class="small tt-muted mb-0">
            <?= count($similarMatches) ?> laporan <?= $report['report_type'] === 'lost' ? 'barang temuan' : 'barang hilang' ?> aktif yang mirip.
          </p>
        </div>
        <span class="match-score-pill"><?= count($similarMatches) ?> Cocok</span>
      </div>

      <div class="match-spotlight-list">
        <?php foreach ($similarMatches as $match): ?>
          <article class="match-card match-card--compact">
            <div class="d-flex align-items-center justify-content-between gap-2">
              <span class="badge-tag <?= $match['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                <?= $match['report_type'] === 'lost' ? 'HILANG' : 'TEMUAN' ?>
              </span>
              <span class="match-score-pill">Skor <?= (int)$match['match_score'] ?></span>
            </div>

            <h3 class="item-card-title mb-0">
              <a href="<?= url('/item.php?id=' . (int)$match['id']) ?>" class="item-card-title-link">
                <?= e($match['title']) ?>
              </a>
            </h3>

            <div class="tt-muted small">
              <?= e($match['location_name']) ?> &bull; <?= format_date($match['event_date']) ?>
            </div>

            <?php if (!empty($match['match_reasons'])): ?>
              <div class="d-flex flex-wrap gap-1">
                <?php foreach (array_slice($match['match_reasons'], 0, 3) as $reason): ?>
                  <span class="match-reason-pill"><?= e($reason) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
              <span class="item-card-ref">#<?= e($match['reference_code']) ?></span>
              <a href="<?= url('/item.php?id=' . (int)$match['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                Periksa &rarr;
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <div class="item-detail-main">
    <div class="surface-card">
      <div class="surface-card-body">
        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
          <span class="badge-tag <?= $report['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
            <?= $report['report_type'] === 'lost' ? 'BARANG HILANG' : 'BARANG TEMUAN' ?>
          </span>
          <?= status_badge((string)$report['status']) ?>
          <span class="item-card-ref ms-auto">#<?= e($report['reference_code']) ?></span>
        </div>

        <h1 class="h3 fw-bold font-display mb-3"><?= e($report['title']) ?></h1>
        <p class="tt-muted mb-4 tt-prose"><?= nl2br(e($report['description'])) ?></p>

        <?php if ($report['report_type'] === 'found' && in_array($report['status'], ['published', 'claim_pending'], true)): ?>
          <?php if (!empty($hasClaimed)): ?>
            <div class="callout-box callout-box--info mb-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                  <strong class="font-display d-block mb-1">Klaim Anda Sedang Diproses</strong>
                  <p class="small mb-0">Administrator sedang memverifikasi bukti kepemilikan yang Anda ajukan.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                  <a href="<?= url('/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                    Status Klaim &rarr;
                  </a>
                  <?php if (!empty($userPendingClaim['id'])): ?>
                    <form
                      action="<?= url('/claim-cancel.php') ?>"
                      method="POST"
                      data-confirm="Batalkan pengajuan klaim kepemilikan untuk barang ini?"
                      data-confirm-title="Batalkan Klaim"
                      data-confirm-ok="Ya, Batalkan"
                      data-confirm-variant="danger"
                    >
                      <?= csrf_field() ?>
                      <input type="hidden" name="claim_id" value="<?= (int)$userPendingClaim['id'] ?>">
                      <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Batalkan Klaim</button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php elseif (!empty($canClaim)): ?>
            <div class="callout-box callout-box--success mb-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                  <h2 class="h6 fw-bold font-display mb-1">Merasa Memiliki Barang Temuan Ini?</h2>
                  <p class="small mb-0">Ajukan klaim dan jelaskan ciri rahasia barang untuk verifikasi resmi di posko.</p>
                </div>
                <a href="<?= url('/claim-create.php?report_id=' . (int)$report['id']) ?>" class="btn-tt btn-tt-primary">
                  Ajukan Klaim Kepemilikan &rarr;
                </a>
              </div>
            </div>
          <?php elseif (!\App\Core\Auth::check()): ?>
            <div class="callout-box callout-box--muted mb-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                  <h2 class="h6 fw-bold font-display mb-1">Merasa Memiliki Barang Temuan Ini?</h2>
                  <p class="small mb-0">Masuk dengan akun mahasiswa terlebih dahulu untuk mengajukan klaim resmi.</p>
                </div>
                <a href="<?= url('/login.php') ?>" class="btn-tt btn-tt-secondary">
                  Masuk untuk Klaim &rarr;
                </a>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>

        <div class="surface-card mb-4">
          <div class="table-responsive-wrap">
            <table class="table-modern table-modern--stackable">
              <tbody>
                <tr>
                  <th scope="row">Kategori</th>
                  <td class="fw-semibold font-display" data-label="Kategori"><?= e($report['category_name']) ?></td>
                </tr>
                <tr>
                  <th scope="row">Lokasi Kejadian</th>
                  <td data-label="Lokasi">
                    <?= e($report['location_name']) ?>
                    <span class="tt-muted">(<?= e($report['location_building']) ?>)</span>
                  </td>
                </tr>
                <tr>
                  <th scope="row">Tanggal &amp; Waktu</th>
                  <td class="font-mono" data-label="Tanggal">
                    <?= format_date($report['event_date']) ?>
                    <?= !empty($report['event_time']) ? ' &bull; ' . e(substr((string)$report['event_time'], 0, 5)) : '' ?>
                  </td>
                </tr>
                <tr>
                  <th scope="row">Warna / Merek</th>
                  <td data-label="Warna / Merek"><?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></td>
                </tr>
                <tr>
                  <th scope="row">Pelapor</th>
                  <td data-label="Pelapor"><?= e($report['author_name']) ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <?php if (!empty($report['private_details'])): ?>
          <div class="secret-box-modern">
            <div class="secret-box-header">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
              <span>Ciri Khusus Rahasia (Hanya Pembuat Laporan &amp; Admin)</span>
            </div>
            <div class="secret-box-body">
              <?= nl2br(e($report['private_details'])) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($statusHistories)): ?>
  <section class="surface-card mb-5" aria-label="Linimasa status laporan">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        Linimasa Status Laporan
      </h2>
      <span class="badge-tag badge-neutral font-mono"><?= count($statusHistories) ?> Riwayat</span>
    </div>
    <div class="surface-card-body">
      <ul class="status-timeline">
        <?php foreach ($statusHistories as $hist): ?>
          <li class="status-timeline-item">
            <span class="status-timeline-dot" aria-hidden="true"></span>
            <div class="flex-grow-1">
              <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-1">
                <div class="d-flex align-items-center gap-2 flex-wrap">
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
