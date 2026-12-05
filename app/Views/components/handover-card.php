<?php
/**
 * Shared P2P Handover Dossier Card Component.
 * Expected variables:
 *   $handoverItem (array<string, mixed>)
 *   $handoverMode ('incoming' | 'outgoing' | 'item_incoming')
 *   $returnTo (string)
 */
$hItem = $handoverItem ?? [];
$hMode = (string)($handoverMode ?? 'incoming');
$hReturnTo = (string)($returnTo ?? '/claims.php');

$isOffer = ($hItem['interaction_type'] ?? 'claim') === 'found_offer';
$hStatus = (string)($hItem['status'] ?? 'pending');

$modifierMap = [
    'pending'          => 'handover-p2p-card--pending',
    'handover_pending' => 'handover-p2p-card--ready',
    'approved'         => 'handover-p2p-card--approved',
    'rejected'         => 'handover-p2p-card--rejected',
    'cancelled'        => 'handover-p2p-card--cancelled',
];
$cardModifier = $modifierMap[$hStatus] ?? '';

$isItemIncoming = $hMode === 'item_incoming';
$isOutgoing = $hMode === 'outgoing';

$partnerName = $isOutgoing
    ? (string)($hItem['reporter_name'] ?? '-')
    : (string)($hItem['claimant_name'] ?? '-');
$partnerEmail = $isOutgoing
    ? (string)($hItem['reporter_email'] ?? '-')
    : (string)($hItem['claimant_email'] ?? '-');
$partnerPhone = $isOutgoing
    ? (string)($hItem['reporter_phone'] ?? '')
    : (string)($hItem['claimant_phone'] ?? '');

$nameWords = preg_split('/\s+/u', trim($partnerName)) ?: [];
$initials = '';
foreach (array_slice($nameWords, 0, 2) as $part) {
    if ($part !== '') {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
    }
}
if ($initials === '') {
    $initials = 'M';
}

$itemUrl = $isOutgoing
    ? url('/item.php?id=' . (int)$hItem['report_id'])
    : url('/item.php?id=' . (int)$hItem['report_id'] . '#serah-terima');

$reportThumb = trim((string)($hItem['report_image'] ?? ''));
if ($reportThumb === '') {
    $reportThumb = 'assets/images/placeholder.svg';
}

$evPath = trim((string)($hItem['evidence_path'] ?? ''));
$evExt = $evPath !== '' ? strtolower(pathinfo($evPath, PATHINFO_EXTENSION)) : '';
$evIsImage = in_array($evExt, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'], true);

$reviewNote = trim((string)($hItem['review_note'] ?? ''));
$hasRightCol = $evPath !== '' || $hStatus === 'handover_pending';
$noteClass = $hStatus === 'approved'
    ? 'handover-result-note--approved'
    : ($hStatus === 'rejected' ? 'handover-result-note--rejected' : '');
?>
<article class="handover-p2p-card <?= e($cardModifier) ?>">
  <header class="handover-p2p-head">
    <div class="handover-head-identity">
      <?php if ($isItemIncoming): ?>
        <div class="handover-avatar" aria-hidden="true"><?= e($initials) ?></div>
      <?php else: ?>
        <a href="<?= $itemUrl ?>" class="handover-thumb-box" aria-label="Foto <?= e($hItem['report_title'] ?? 'Barang') ?>">
          <?= picture_asset($reportThumb, (string)($hItem['report_title'] ?? ''), 'handover-thumb-img', ['decoding' => 'async']) ?>
        </a>
      <?php endif; ?>

      <div class="handover-p2p-head-main">
        <div class="handover-p2p-badges">
          <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
            <?= $isOffer ? 'PENEMUAN BARANG' : 'KLAIM MILIK' ?>
          </span>
          <?php if (!$isItemIncoming && !empty($hItem['reference_code'])): ?>
            <span class="item-card-ref">#<?= e($hItem['reference_code']) ?></span>
          <?php endif; ?>
          <span class="item-card-ref">Pengajuan #<?= (int)$hItem['id'] ?></span>
        </div>

        <h3 class="handover-p2p-title">
          <?php if ($isItemIncoming): ?>
            <?= e($partnerName) ?>
          <?php else: ?>
            <a href="<?= $itemUrl ?>" class="item-card-title-link">
              <?= e($hItem['report_title'] ?? '') ?>
            </a>
          <?php endif; ?>
        </h3>

        <div class="handover-p2p-meta">
          <?php if ($isItemIncoming): ?>
            <span><?= $isOffer ? 'Menemukan Barang' : 'Mengajukan Klaim' ?></span>
          <?php else: ?>
            <span><?= $isOutgoing ? 'Pelapor' : 'Dari' ?>: <strong><?= e($partnerName) ?></strong></span>
          <?php endif; ?>
          <span aria-hidden="true">&bull;</span>
          <span class="font-mono"><?= format_datetime($hItem['created_at'] ?? null) ?></span>
        </div>
      </div>
    </div>

    <div class="handover-head-side">
      <?= status_badge($hStatus) ?>
      <?php if (!$isItemIncoming): ?>
        <a href="<?= $itemUrl ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
          <?= $isOutgoing ? 'Lihat Barang' : 'Buka Halaman Barang' ?> &rarr;
        </a>
      <?php endif; ?>
    </div>
  </header>

  <div class="handover-p2p-body">
    <div class="handover-split-grid <?= $hasRightCol ? '' : 'handover-split-grid--single' ?>">
      <div class="handover-narrative-col">
        <div class="handover-quote-box">
          <span class="handover-quote-kicker"><?= $isOutgoing ? 'Pesan Pengajuan Saya' : 'Keterangan Pengajuan' ?></span>
          <?= nl2br(e((string)($hItem['claim_message'] ?? ''))) ?>
        </div>

        <?php if ($reviewNote !== '' && $hStatus !== 'pending' && $hStatus !== 'handover_pending'): ?>
          <div class="handover-result-note <?= e($noteClass) ?>">
            <svg class="handover-result-note-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
              <?php if ($hStatus === 'approved'): ?>
                <polyline points="20 6 9 17 4 12"></polyline>
              <?php else: ?>
                <circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>
              <?php endif; ?>
            </svg>
            <div>
              <strong>Catatan:</strong> <?= e($reviewNote) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($hasRightCol): ?>
        <div class="handover-side-col">
          <?php if ($hStatus === 'handover_pending'): ?>
            <div class="handover-contact-grid">
              <div class="handover-contact-item">
                <span class="handover-contact-label"><?= $isOutgoing ? 'Kontak Pelapor' : 'Nama Pasangan' ?></span>
                <strong><?= e($partnerName) ?></strong>
              </div>
              <div class="handover-contact-item">
                <span class="handover-contact-label">Email Kampus</span>
                <span><?= e($partnerEmail ?: '-') ?></span>
              </div>
              <div class="handover-contact-item">
                <span class="handover-contact-label">No. HP / WhatsApp</span>
                <span><?= e($partnerPhone !== '' ? $partnerPhone : 'Tidak dicantumkan') ?></span>
              </div>
            </div>

            <div class="handover-confirm-strip">
              <span class="handover-confirm-badge <?= !empty($hItem['reporter_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                <?= $isOutgoing ? 'Pelapor' : 'Pelapor (Anda)' ?>: <?= !empty($hItem['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
              </span>
              <span class="handover-confirm-badge <?= !empty($hItem['claimant_confirmed_at']) ? 'handover-confirm-badge--done' : '' ?>">
                <?= $isOutgoing ? 'Anda' : ($isOffer ? 'Penemu' : 'Pemohon') ?>: <?= !empty($hItem['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
              </span>
            </div>
          <?php endif; ?>

          <?php if ($evPath !== ''): ?>
            <div class="handover-evidence-tile">
              <div class="handover-evidence-preview">
                <?php if ($evIsImage): ?>
                  <img src="<?= asset($evPath) ?>" alt="Lampiran <?= e($hItem['evidence_name'] ?: 'Bukti') ?>" decoding="async">
                <?php else: ?>
                  <span><?= e(strtoupper($evExt ?: 'DOC')) ?></span>
                <?php endif; ?>
              </div>
              <div class="handover-evidence-info">
                <span class="handover-quote-kicker mb-0">Lampiran Bukti</span>
                <span class="handover-evidence-name" title="<?= e($hItem['evidence_name'] ?: 'Berkas Bukti') ?>">
                  <?= e($hItem['evidence_name'] ?: 'Berkas Bukti') ?>
                </span>
              </div>
              <a href="<?= asset($evPath) ?>" target="_blank" rel="noopener" class="btn-tt btn-tt-secondary btn-tt-sm flex-shrink-0">
                Lihat Lampiran &nearr;
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if (!$isOutgoing && $hStatus === 'pending'): ?>
      <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
        <?= csrf_field() ?>
        <input type="hidden" name="claim_id" value="<?= (int)$hItem['id'] ?>">
        <input type="hidden" name="return_to" value="<?= e($hReturnTo) ?>">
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
          <?= $isItemIncoming ? 'Tolak Pengajuan' : 'Tolak' ?>
        </button>
      </form>
    <?php elseif ($hStatus === 'handover_pending'): ?>
      <?php $myConfirmed = $isOutgoing ? !empty($hItem['claimant_confirmed_at']) : !empty($hItem['reporter_confirmed_at']); ?>
      <form action="<?= url('/handover-respond.php') ?>" method="POST" class="handover-action-row">
        <?= csrf_field() ?>
        <input type="hidden" name="claim_id" value="<?= (int)$hItem['id'] ?>">
        <input type="hidden" name="return_to" value="<?= e($hReturnTo) ?>">
        <?php if (!$isOutgoing): ?>
          <input
            type="text"
            name="note"
            class="handover-note-input"
            placeholder="Catatan singkat serah terima atau pembatalan (opsional)..."
            maxlength="240"
          >
        <?php endif; ?>
        <?php if (!$myConfirmed): ?>
          <button type="submit" name="action" value="confirm_handover" class="btn-tt btn-tt-primary btn-tt-sm">
            Terima Serah Terima
          </button>
        <?php else: ?>
          <span class="small tt-found-text fw-semibold">
            <?= $isOutgoing ? 'Menunggu pelapor mengonfirmasi...' : 'Menunggu pasangan mengonfirmasi...' ?>
          </span>
        <?php endif; ?>
        <button type="submit" name="action" value="decline_handover" class="btn-tt btn-tt-danger btn-tt-sm">
          Tolak Serah Terima
        </button>
      </form>
    <?php elseif ($isOutgoing && $hStatus === 'pending'): ?>
      <div class="handover-action-row justify-content-between">
        <span class="small tt-muted"><?= e($reviewNote !== '' ? $reviewNote : 'Menunggu tanggapan pelapor...') ?></span>
        <form
          action="<?= url('/claim-cancel.php') ?>"
          method="POST"
          class="d-inline"
          data-confirm="Batalkan pengajuan untuk barang &quot;<?= e($hItem['report_title'] ?? '') ?>&quot;?"
          data-confirm-title="Batalkan Pengajuan"
          data-confirm-ok="Ya, Batalkan"
          data-confirm-variant="danger"
        >
          <?= csrf_field() ?>
          <input type="hidden" name="claim_id" value="<?= (int)$hItem['id'] ?>">
          <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Batalkan Pengajuan</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</article>
