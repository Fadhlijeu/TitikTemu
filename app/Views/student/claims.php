<?php
$incomingHandovers = $incomingHandovers ?? [];
$claims = $claims ?? [];
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Serah Terima &amp; Klaim Saya</h1>
    <p class="tt-muted mb-0 small">Kelola permintaan serah terima yang masuk ke laporan Anda serta status klaim atau penemuan yang Anda ajukan langsung antar mahasiswa.</p>
  </div>
  <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
    Jelajahi Katalog &rarr;
  </a>
</div>

<!-- Section 1: Incoming Handover Requests on Reports Created by Current User -->
<section class="surface-card mb-4" aria-label="Serah terima masuk untuk laporan saya">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">Serah Terima Masuk untuk Laporan Saya</h2>
    <span class="badge-tag badge-neutral font-mono"><?= count($incomingHandovers) ?> Masuk</span>
  </div>
  <div class="surface-card-body">
    <?php if (!empty($incomingHandovers)): ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($incomingHandovers as $ih): ?>
          <?php
          $isOffer = ($ih['interaction_type'] ?? 'claim') === 'found_offer';
          $ihStatus = (string)($ih['status'] ?? 'pending');
          ?>
          <article class="handover-p2p-card <?= $ihStatus === 'handover_pending' ? 'handover-p2p-card--ready' : '' ?>">
            <div class="handover-p2p-head">
              <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                  <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                    <?= $isOffer ? 'PENEMUAN BARANG' : 'KLAIM MILIK' ?>
                  </span>
                  <?= status_badge($ihStatus) ?>
                  <span class="item-card-ref">#<?= e($ih['reference_code']) ?> &bull; Pengajuan #<?= (int)$ih['id'] ?></span>
                </div>
                <h3 class="h6 fw-bold font-display mb-1">
                  <a href="<?= url('/item.php?id=' . (int)$ih['report_id'] . '#serah-terima') ?>" class="item-card-title-link">
                    <?= e($ih['report_title']) ?>
                  </a>
                </h3>
                <div class="small tt-muted">
                  Dari: <strong><?= e($ih['claimant_name']) ?></strong> &bull; <?= format_datetime($ih['created_at']) ?>
                </div>
              </div>
              <a href="<?= url('/item.php?id=' . (int)$ih['report_id'] . '#serah-terima') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                Buka Halaman Barang
              </a>
            </div>

            <div class="admin-inset-card small tt-prose">
              <?= nl2br(e($ih['claim_message'])) ?>
            </div>

            <?php if (!empty($ih['evidence_path'])): ?>
              <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap small">
                <span class="tt-muted">Lampiran: <strong><?= e($ih['evidence_name'] ?: 'Berkas Bukti') ?></strong></span>
                <a href="<?= asset($ih['evidence_path']) ?>" target="_blank" rel="noopener" class="btn-tt btn-tt-secondary btn-tt-sm">
                  Lihat Lampiran &nearr;
                </a>
              </div>
            <?php endif; ?>

            <?php if ($ihStatus === 'pending'): ?>
              <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
                <?= csrf_field() ?>
                <input type="hidden" name="claim_id" value="<?= (int)$ih['id'] ?>">
                <input type="hidden" name="return_to" value="/claims.php">
                <input
                  type="text"
                  name="note"
                  class="handover-note-input"
                  placeholder="Catatan tempat ketemu di kampus atau alasan penolakan (opsional)..."
                  maxlength="240"
                >
                <button type="submit" name="action" value="reporter_accept" class="btn-tt btn-tt-primary btn-tt-sm">
                  Terima Pengajuan
                </button>
                <button type="submit" name="action" value="reporter_decline" class="btn-tt btn-tt-danger btn-tt-sm">
                  Tolak
                </button>
              </form>
            <?php elseif ($ihStatus === 'handover_pending'): ?>
              <div class="handover-contact-grid">
                <div class="handover-contact-item">
                  <span class="handover-contact-label">Nama Pasangan</span>
                  <strong><?= e($ih['claimant_name']) ?></strong>
                </div>
                <div class="handover-contact-item">
                  <span class="handover-contact-label">Email Kampus</span>
                  <span><?= e($ih['claimant_email'] ?: '-') ?></span>
                </div>
                <div class="handover-contact-item">
                  <span class="handover-contact-label">No. HP / WhatsApp</span>
                  <span><?= e($ih['claimant_phone'] ?: 'Tidak dicantumkan') ?></span>
                </div>
              </div>

              <div class="handover-confirm-strip">
                <span class="handover-confirm-badge <?= !empty($ih['reporter_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                  Pelapor (Anda): <?= !empty($ih['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
                </span>
                <span class="handover-confirm-badge <?= !empty($ih['claimant_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                  <?= $isOffer ? 'Penemu' : 'Pemohon' ?>: <?= !empty($ih['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
                </span>
              </div>

              <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
                <?= csrf_field() ?>
                <input type="hidden" name="claim_id" value="<?= (int)$ih['id'] ?>">
                <input type="hidden" name="return_to" value="/claims.php">
                <input
                  type="text"
                  name="note"
                  class="handover-note-input"
                  placeholder="Catatan serah terima atau alasan pembatalan (opsional)..."
                  maxlength="240"
                >
                <?php if (empty($ih['reporter_confirmed_at'])): ?>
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
            <?php elseif (!empty($ih['review_note'])): ?>
              <div class="small tt-muted">
                <strong>Catatan:</strong> <?= e($ih['review_note']) ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3 class="empty-state-title">Belum Ada Pengajuan Masuk</h3>
        <p class="empty-state-desc mb-0">Ketika mahasiswa lain mengajukan klaim atau melaporkan telah menemukan barang Anda, pengajuannya akan muncul di sini.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Section 2: Outgoing Requests Submitted by Current User -->
<section class="surface-card mb-4" aria-label="Pengajuan klaim dan penemuan yang saya ajukan">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">Pengajuan Klaim &amp; Penemuan yang Saya Ajukan</h2>
    <span class="badge-tag badge-neutral font-mono"><?= count($claims) ?> Pengajuan</span>
  </div>
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Barang &amp; Jenis</th>
          <th>Waktu</th>
          <th>Keterangan &amp; Kontak Serah Terima</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($claims)): ?>
          <?php foreach ($claims as $cl): ?>
            <?php
            $isOffer = ($cl['interaction_type'] ?? 'claim') === 'found_offer';
            $clStatus = (string)($cl['status'] ?? 'pending');
            ?>
            <tr>
              <td data-label="Barang">
                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                  <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                    <?= $isOffer ? 'PENEMUAN' : 'KLAIM MILIK' ?>
                  </span>
                  <span class="item-card-ref">#<?= e($cl['reference_code']) ?></span>
                </div>
                <div class="fw-bold font-display">
                  <a href="<?= url('/item.php?id=' . (int)$cl['report_id']) ?>" class="item-card-title-link">
                    <?= e($cl['report_title']) ?>
                  </a>
                </div>
                <div class="small tt-muted">Pelapor: <?= e($cl['reporter_name'] ?? '-') ?></div>
              </td>
              <td class="text-nowrap small tt-muted font-mono" data-label="Waktu"><?= format_datetime($cl['created_at']) ?></td>
              <td class="small tt-prose" data-label="Keterangan">
                <div class="tt-muted mb-1"><?= e(mb_strimwidth((string)$cl['claim_message'], 0, 110, '...')) ?></div>
                <?php if ($clStatus === 'handover_pending'): ?>
                  <div class="handover-contact-grid mt-2">
                    <div class="handover-contact-item">
                      <span class="handover-contact-label">Kontak Pelapor</span>
                      <strong><?= e($cl['reporter_name'] ?? '-') ?></strong>
                    </div>
                    <div class="handover-contact-item">
                      <span class="handover-contact-label">Email</span>
                      <span><?= e($cl['reporter_email'] ?? '-') ?></span>
                    </div>
                    <div class="handover-contact-item">
                      <span class="handover-contact-label">No. HP / WA</span>
                      <span><?= e(($cl['reporter_phone'] ?? '') !== '' ? $cl['reporter_phone'] : 'Tidak dicantumkan') ?></span>
                    </div>
                  </div>
                  <div class="handover-confirm-strip mt-2">
                    <span class="handover-confirm-badge <?= !empty($cl['reporter_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                      Pelapor: <?= !empty($cl['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
                    </span>
                    <span class="handover-confirm-badge <?= !empty($cl['claimant_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                      Anda: <?= !empty($cl['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
                    </span>
                  </div>
                <?php elseif (!empty($cl['review_note'])): ?>
                  <div class="small"><strong>Catatan:</strong> <?= e($cl['review_note']) ?></div>
                <?php else: ?>
                  <div class="small tt-muted">Menunggu tanggapan pelapor...</div>
                <?php endif; ?>
              </td>
              <td data-label="Status">
                <?= status_badge($clStatus) ?>
              </td>
              <td class="text-end text-nowrap" data-label="Aksi">
                <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                  <a href="<?= url('/item.php?id=' . (int)$cl['report_id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                    Lihat Barang
                  </a>
                  <?php if ($clStatus === 'pending'): ?>
                    <form
                      action="<?= url('/claim-cancel.php') ?>"
                      method="POST"
                      class="d-inline"
                      data-confirm="Batalkan pengajuan untuk barang &quot;<?= e($cl['report_title']) ?>&quot;?"
                      data-confirm-title="Batalkan Pengajuan"
                      data-confirm-ok="Ya, Batalkan"
                      data-confirm-variant="danger"
                    >
                      <?= csrf_field() ?>
                      <input type="hidden" name="claim_id" value="<?= (int)$cl['id'] ?>">
                      <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Batalkan</button>
                    </form>
                  <?php elseif ($clStatus === 'handover_pending'): ?>
                    <form action="<?= url('/handover-respond.php') ?>" method="POST" class="d-inline-flex gap-1">
                      <?= csrf_field() ?>
                      <input type="hidden" name="claim_id" value="<?= (int)$cl['id'] ?>">
                      <input type="hidden" name="return_to" value="/claims.php">
                      <?php if (empty($cl['claimant_confirmed_at'])): ?>
                        <button type="submit" name="action" value="confirm_handover" class="btn-tt btn-tt-primary btn-tt-sm">
                          Terima Serah Terima
                        </button>
                      <?php endif; ?>
                      <button type="submit" name="action" value="decline_handover" class="btn-tt btn-tt-danger btn-tt-sm">
                        Tolak
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="p-4">
              <div class="empty-state">
                <h3 class="empty-state-title">Belum Ada Pengajuan Klaim atau Penemuan</h3>
                <p class="empty-state-desc">Anda belum pernah mengajukan klaim kepemilikan maupun melaporkan penemuan atas barang di katalog.</p>
                <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-primary btn-tt-sm">Lihat Katalog Kampus</a>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
