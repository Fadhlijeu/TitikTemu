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

        <?php if (!empty($isOwner) && !empty($incomingClaims)): ?>
          <?php
          $activeIncomingCount = count(array_filter(
              $incomingClaims,
              static fn(array $c): bool => in_array($c['status'] ?? '', ['pending', 'handover_pending'], true)
          ));
          ?>
          <div class="callout-box <?= $activeIncomingCount > 0 ? 'callout-box--info' : 'callout-box--muted' ?> mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
              <div>
                <strong class="font-display d-block mb-1">
                  <?= $activeIncomingCount > 0
                      ? $activeIncomingCount . ' Pengajuan Serah Terima Menunggu Tindakan Anda'
                      : count($incomingClaims) . ' Riwayat Pengajuan Serah Terima pada Laporan Ini' ?>
                </strong>
                <p class="small mb-0">Anda dapat langsung menyetujui, menolak, atau mengonfirmasi serah terima dengan mahasiswa terkait tanpa perlu persetujuan admin.</p>
              </div>
              <a href="#serah-terima" class="btn-tt btn-tt-primary btn-tt-sm">Kelola Serah Terima &darr;</a>
            </div>
          </div>
        <?php endif; ?>

        <?php
        $userClaimStatus = $userActiveClaim['status'] ?? null;
        $isLostTarget = ($report['report_type'] ?? '') === 'lost';
        ?>

        <?php if (empty($isOwner) && $userActiveClaim && $userClaimStatus === 'handover_pending'): ?>
          <?php $isOfferClaim = ($userActiveClaim['interaction_type'] ?? 'claim') === 'found_offer'; ?>
          <div class="handover-p2p-card handover-p2p-card--ready mb-4">
            <div class="handover-p2p-head">
              <div>
                <h2 class="h6 fw-bold font-display mb-1">Pelapor Menyetujui — Siap Serah Terima Antar Mahasiswa</h2>
                <p class="small tt-muted mb-0">Koordinasikan pertemuan di lingkungan kampus melalui kontak di bawah, lalu masing-masing menekan <strong>Terima Serah Terima</strong>.</p>
              </div>
              <?= status_badge('handover_pending') ?>
            </div>

            <?php if (!empty($handoverPartnerContact)): ?>
              <div class="handover-contact-grid">
                <div class="handover-contact-item">
                  <span class="handover-contact-label">Nama Pelapor</span>
                  <strong><?= e($handoverPartnerContact['name'] ?? '-') ?></strong>
                </div>
                <div class="handover-contact-item">
                  <span class="handover-contact-label">Email Kampus</span>
                  <span><?= e($handoverPartnerContact['email'] ?? '-') ?></span>
                </div>
                <div class="handover-contact-item">
                  <span class="handover-contact-label">No. HP / WhatsApp</span>
                  <span><?= e(($handoverPartnerContact['phone'] ?? '') !== '' ? $handoverPartnerContact['phone'] : 'Tidak dicantumkan') ?></span>
                </div>
              </div>
            <?php endif; ?>

            <div class="handover-confirm-strip">
              <span class="handover-confirm-badge <?= !empty($userActiveClaim['reporter_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                Pelapor: <?= !empty($userActiveClaim['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
              </span>
              <span class="handover-confirm-badge <?= !empty($userActiveClaim['claimant_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                <?= $isOfferClaim ? 'Penemu (Anda)' : 'Pemohon (Anda)' ?>: <?= !empty($userActiveClaim['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
              </span>
            </div>

            <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
              <?= csrf_field() ?>
              <input type="hidden" name="claim_id" value="<?= (int)$userActiveClaim['id'] ?>">
              <input type="hidden" name="return_to" value="/item.php?id=<?= (int)$report['id'] ?>">
              <input
                type="text"
                name="note"
                class="handover-note-input"
                placeholder="Catatan singkat serah terima (opsional)..."
                maxlength="240"
              >
              <?php if (empty($userActiveClaim['claimant_confirmed_at'])): ?>
                <button type="submit" name="action" value="confirm_handover" class="btn-tt btn-tt-primary btn-tt-sm">
                  Terima Serah Terima
                </button>
              <?php else: ?>
                <span class="small tt-found-text fw-semibold">Menunggu pelapor mengonfirmasi...</span>
              <?php endif; ?>
              <button type="submit" name="action" value="decline_handover" class="btn-tt btn-tt-danger btn-tt-sm">
                Tolak Serah Terima
              </button>
            </form>
          </div>
        <?php elseif (empty($isOwner) && $userActiveClaim && $userClaimStatus === 'approved'): ?>
          <div class="callout-box callout-box--success mb-4">
            <strong class="font-display d-block mb-1">Serah Terima Telah Selesai Diverifikasi</strong>
            <p class="small mb-0">Barang ini telah resmi diserahterimakan antara pelapor dan Anda.</p>
          </div>
        <?php elseif (in_array($report['report_type'], ['found', 'lost'], true) && in_array($report['status'], ['published', 'claim_pending'], true)): ?>
          <?php if (!empty($hasClaimed) && $userClaimStatus === 'pending'): ?>
            <div class="callout-box callout-box--info mb-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                  <strong class="font-display d-block mb-1">
                    <?= $isLostTarget ? 'Konfirmasi Penemuan Anda Menunggu Pelapor' : 'Klaim Anda Menunggu Tanggapan Pelapor' ?>
                  </strong>
                  <p class="small mb-0">Pelapor akan meninjau pengajuan Anda secara langsung dan dapat menyetujuinya agar kalian bisa berkoordinasi serah terima di kampus.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                  <a href="<?= url('/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                    Status Serah Terima &rarr;
                  </a>
                  <?php if (!empty($userPendingClaim['id'])): ?>
                    <form
                      action="<?= url('/claim-cancel.php') ?>"
                      method="POST"
                      data-confirm="Batalkan pengajuan ini?"
                      data-confirm-title="Batalkan Pengajuan"
                      data-confirm-ok="Ya, Batalkan"
                      data-confirm-variant="danger"
                    >
                      <?= csrf_field() ?>
                      <input type="hidden" name="claim_id" value="<?= (int)$userPendingClaim['id'] ?>">
                      <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Batalkan</button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php elseif (!empty($canClaim)): ?>
            <div class="callout-box <?= $isLostTarget ? 'callout-box--warning' : 'callout-box--success' ?> mb-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                  <h2 class="h6 fw-bold font-display mb-1">
                    <?= $isLostTarget ? 'Menemukan Barang Hilang Ini?' : 'Merasa Memiliki Barang Temuan Ini?' ?>
                  </h2>
                  <p class="small mb-0">
                    <?= $isLostTarget
                        ? 'Beri tahu mahasiswa pelapor lokasi penemuannya untuk berkoordinasi langsung dan mengonfirmasi serah terima.'
                        : 'Ajukan klaim dan jelaskan ciri rahasia barang langsung kepada pelapor untuk serah terima antar mahasiswa.' ?>
                  </p>
                </div>
                <a href="<?= url('/claim-create.php?report_id=' . (int)$report['id']) ?>" class="btn-tt <?= $isLostTarget ? 'btn-tt-lost' : 'btn-tt-primary' ?>">
                  <?= $isLostTarget ? 'Saya Menemukan Barang Ini &rarr;' : 'Ajukan Klaim Kepemilikan &rarr;' ?>
                </a>
              </div>
            </div>
          <?php elseif (!\App\Core\Auth::check()): ?>
            <div class="callout-box callout-box--muted mb-4">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                  <h2 class="h6 fw-bold font-display mb-1">
                    <?= $isLostTarget ? 'Menemukan Barang Hilang Ini?' : 'Merasa Memiliki Barang Temuan Ini?' ?>
                  </h2>
                  <p class="small mb-0">
                    <?= $isLostTarget
                        ? 'Masuk dengan akun mahasiswa untuk melaporkan penemuan langsung ke pemiliknya.'
                        : 'Masuk dengan akun mahasiswa terlebih dahulu untuk mengajukan klaim langsung ke pelapor.' ?>
                  </p>
                </div>
                <a href="<?= url('/login.php') ?>" class="btn-tt btn-tt-secondary">
                  <?= $isLostTarget ? 'Masuk untuk Lapor Penemuan &rarr;' : 'Masuk untuk Klaim &rarr;' ?>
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
              <span>Ciri Khusus Rahasia (Tersembunyi dari Publik)</span>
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

<?php if (!empty($isOwner) && in_array($report['report_type'], ['lost', 'found'], true)): ?>
  <?php $incomingList = $incomingClaims ?? []; ?>
  <section id="serah-terima" class="surface-card mb-5" aria-label="Panel serah terima pelapor">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">
        Panel Serah Terima Pelapor
      </h2>
      <span class="badge-tag badge-neutral font-mono"><?= count($incomingList) ?> Pengajuan</span>
    </div>
    <div class="surface-card-body">
      <?php if (!empty($incomingList)): ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($incomingList as $ic): ?>
            <?php
            $isOffer = ($ic['interaction_type'] ?? 'claim') === 'found_offer';
            $icStatus = (string)($ic['status'] ?? 'pending');
            ?>
            <article class="handover-p2p-card <?= $icStatus === 'handover_pending' ? 'handover-p2p-card--ready' : '' ?>">
              <div class="handover-p2p-head">
                <div>
                  <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                      <?= $isOffer ? 'PENEMUAN BARANG' : 'KLAIM KEPEMILIKAN' ?>
                    </span>
                    <?= status_badge($icStatus) ?>
                    <span class="item-card-ref">#<?= (int)$ic['id'] ?></span>
                  </div>
                  <div class="fw-bold font-display">
                    <?= e($ic['claimant_name']) ?>
                  </div>
                  <div class="small tt-muted font-mono"><?= format_datetime($ic['created_at']) ?></div>
                </div>
              </div>

              <div class="admin-inset-card small tt-prose">
                <?= nl2br(e($ic['claim_message'])) ?>
              </div>

              <?php if (!empty($ic['evidence_path'])): ?>
                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap small">
                  <span class="tt-muted">Lampiran: <strong><?= e($ic['evidence_name'] ?: 'Berkas Bukti') ?></strong></span>
                  <a href="<?= asset($ic['evidence_path']) ?>" target="_blank" rel="noopener" class="btn-tt btn-tt-secondary btn-tt-sm">
                    Lihat Lampiran &nearr;
                  </a>
                </div>
              <?php endif; ?>

              <?php if ($icStatus === 'pending'): ?>
                <p class="small tt-muted mb-0">
                  Setujui pengajuan jika keterangan cocok untuk membuka kontak kedua mahasiswa dan melanjutkan serah terima.
                </p>
                <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
                  <?= csrf_field() ?>
                  <input type="hidden" name="claim_id" value="<?= (int)$ic['id'] ?>">
                  <input type="hidden" name="return_to" value="/item.php?id=<?= (int)$report['id'] ?>#serah-terima">
                  <input
                    type="text"
                    name="note"
                    class="handover-note-input"
                    placeholder="Catatan titik ketemu di kampus atau alasan penolakan (opsional)..."
                    maxlength="240"
                  >
                  <button type="submit" name="action" value="reporter_accept" class="btn-tt btn-tt-primary btn-tt-sm">
                    Terima Pengajuan
                  </button>
                  <button type="submit" name="action" value="reporter_decline" class="btn-tt btn-tt-danger btn-tt-sm">
                    Tolak Pengajuan
                  </button>
                </form>
              <?php elseif ($icStatus === 'handover_pending'): ?>
                <div class="handover-contact-grid">
                  <div class="handover-contact-item">
                    <span class="handover-contact-label">Nama Pasangan</span>
                    <strong><?= e($ic['claimant_name']) ?></strong>
                  </div>
                  <div class="handover-contact-item">
                    <span class="handover-contact-label">Email Kampus</span>
                    <span><?= e($ic['claimant_email'] ?: '-') ?></span>
                  </div>
                  <div class="handover-contact-item">
                    <span class="handover-contact-label">No. HP / WhatsApp</span>
                    <span><?= e(($ic['claimant_phone'] ?? '') !== '' ? $ic['claimant_phone'] : 'Tidak dicantumkan') ?></span>
                  </div>
                </div>

                <div class="handover-confirm-strip">
                  <span class="handover-confirm-badge <?= !empty($ic['reporter_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                    Pelapor (Anda): <?= !empty($ic['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
                  </span>
                  <span class="handover-confirm-badge <?= !empty($ic['claimant_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                    <?= $isOffer ? 'Penemu' : 'Pemohon' ?>: <?= !empty($ic['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
                  </span>
                </div>

                <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
                  <?= csrf_field() ?>
                  <input type="hidden" name="claim_id" value="<?= (int)$ic['id'] ?>">
                  <input type="hidden" name="return_to" value="/item.php?id=<?= (int)$report['id'] ?>#serah-terima">
                  <input
                    type="text"
                    name="note"
                    class="handover-note-input"
                    placeholder="Catatan singkat serah terima (opsional)..."
                    maxlength="240"
                  >
                  <?php if (empty($ic['reporter_confirmed_at'])): ?>
                    <button type="submit" name="action" value="confirm_handover" class="btn-tt btn-tt-primary btn-tt-sm">
                      Terima Serah Terima
                    </button>
                  <?php else: ?>
                    <span class="small tt-found-text fw-semibold">Menunggu pasangan mengonfirmasi...</span>
                  <?php endif; ?>
                  <button type="submit" name="action" value="decline_handover" class="btn-tt btn-tt-danger btn-tt-sm">
                    Tolak Serah Terima
                  </button>
                </form>
              <?php elseif (!empty($ic['review_note'])): ?>
                <div class="small tt-muted">
                  <strong>Catatan:</strong> <?= e($ic['review_note']) ?>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <h3 class="empty-state-title">Belum Ada Pengajuan Serah Terima</h3>
          <p class="empty-state-desc mb-0">Ketika mahasiswa lain mengajukan <?= $report['report_type'] === 'lost' ? 'konfirmasi penemuan' : 'klaim kepemilikan' ?>, Anda dapat langsung menerima atau menolaknya di panel ini tanpa perlu persetujuan admin.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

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
