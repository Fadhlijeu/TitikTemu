<?php
/**
 * Shared P2P Handover Dossier Card Component (Warm Tactile Bento Layout).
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

$evPath = trim((string)($hItem['evidence_path'] ?? ''));
$evName = trim((string)($hItem['evidence_name'] ?? ''));
$evExt = $evPath !== '' ? strtolower(pathinfo($evPath, PATHINFO_EXTENSION)) : '';
$evIsImage = in_array($evExt, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'], true);

$reviewNote = trim((string)($hItem['review_note'] ?? ''));
$hasRightCol = $evPath !== '' || $hStatus === 'handover_pending';
$noteClass = $hStatus === 'approved'
    ? 'handover-result-note--approved'
    : ($hStatus === 'rejected' ? 'handover-result-note--rejected' : '');

$refCode = trim((string)($hItem['reference_code'] ?? ''));
$copySvg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';
?>
<article class="handover-p2p-card <?= e($cardModifier) ?>">
  <?php if ($isItemIncoming): ?>
    <header class="handover-p2p-head">
      <div class="handover-head-identity">
        <div class="handover-avatar" aria-hidden="true"><?= e($initials) ?></div>
        <div class="handover-p2p-head-main">
          <div class="handover-p2p-badges">
            <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
              <?= $isOffer ? 'PENEMUAN BARANG' : 'KLAIM MILIK' ?>
            </span>
            <span class="item-card-ref">Pengajuan #<?= (int)$hItem['id'] ?></span>
          </div>
          <h3 class="handover-p2p-title"><?= e($partnerName) ?></h3>
          <div class="handover-p2p-meta">
            <span><?= $isOffer ? 'Menemukan Barang' : 'Mengajukan Klaim' ?></span>
            <span aria-hidden="true">&bull;</span>
            <span class="font-mono"><?= format_datetime($hItem['created_at'] ?? null) ?></span>
          </div>
        </div>
      </div>

      <div class="handover-head-side">
        <?php if ($hStatus === 'handover_pending'): ?>
          <span class="handover-status-solid-ready">
            <span class="handover-status-dot" aria-hidden="true"></span>
            Siap Serah Terima
          </span>
        <?php else: ?>
          <?= status_badge($hStatus) ?>
        <?php endif; ?>
      </div>
    </header>
  <?php else: ?>
    <header class="handover-p2p-head handover-p2p-head--claims">
      <div class="handover-claims-topline">
        <div class="handover-p2p-badges">
          <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
            <?= $isOffer ? 'PENEMUAN BARANG' : 'KLAIM MILIK' ?>
          </span>
          <?= status_badge($hStatus) ?>
          <?php if ($refCode !== ''): ?>
            <span class="handover-ref-chip">
              <span>#<?= e($refCode) ?></span>
              <button
                type="button"
                class="handover-copy-btn handover-copy-btn--bare"
                data-copy-text="#<?= e($refCode) ?>"
                aria-label="Salin kode referensi #<?= e($refCode) ?>"
                title="Salin kode referensi"
              >
                <?= $copySvg ?>
              </button>
            </span>
          <?php endif; ?>
          <span class="item-card-ref">&bull; Pengajuan #<?= (int)$hItem['id'] ?></span>
        </div>

        <a href="<?= $itemUrl ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
          <?= $isOutgoing ? 'Lihat Barang' : 'Buka Halaman Barang' ?> &nearr;
        </a>
      </div>

      <h3 class="handover-p2p-title">
        <a href="<?= $itemUrl ?>" class="item-card-title-link">
          <?= e($hItem['report_title'] ?? '') ?>
        </a>
      </h3>

      <div class="handover-p2p-meta">
        <span class="handover-avatar handover-avatar--soft" aria-hidden="true"><?= e($initials) ?></span>
        <span><?= $isOutgoing ? 'Pelapor' : 'Dari' ?>: <strong><?= e($partnerName) ?></strong></span>
        <span aria-hidden="true">&bull;</span>
        <span class="font-mono"><?= format_datetime($hItem['created_at'] ?? null) ?></span>
      </div>
    </header>
  <?php endif; ?>

  <div class="handover-p2p-body">
    <div class="handover-split-grid <?= $hasRightCol ? '' : 'handover-split-grid--single' ?>">
      <div class="handover-narrative-col">
        <div class="handover-quote-box">
          <span class="handover-quote-kicker"><?= $isOutgoing ? 'Pesan Pengajuan Saya' : 'Keterangan Pengajuan' ?></span>
          <div><?= nl2br(e((string)($hItem['claim_message'] ?? ''))) ?></div>
          <div class="handover-quote-foot">
            <span><?= $isOffer ? 'Catatan lokasi & ciri temuan' : 'Ciri kepemilikan & kronologi' ?></span>
            <span class="font-mono fw-semibold">ID #<?= (int)$hItem['id'] ?></span>
          </div>
        </div>

        <?php if ($hStatus === 'handover_pending'): ?>
          <div class="handover-status-card">
            <span class="handover-quote-kicker">Status Konfirmasi</span>
            <div class="handover-status-row">
              <span><?= $isOutgoing ? 'Pelapor' : 'Pelapor (Anda)' ?></span>
              <span class="handover-confirm-pill <?= !empty($hItem['reporter_confirmed_at']) ? 'handover-confirm-pill--done' : '' ?>">
                <span class="handover-confirm-pill-dot" aria-hidden="true"></span>
                <?= !empty($hItem['reporter_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
              </span>
            </div>
            <div class="handover-status-row">
              <span><?= $isOutgoing ? 'Anda' : ($isOffer ? 'Penemu' : 'Pemohon') ?></span>
              <span class="handover-confirm-pill <?= !empty($hItem['claimant_confirmed_at']) ? 'handover-confirm-pill--done' : '' ?>">
                <span class="handover-confirm-pill-dot" aria-hidden="true"></span>
                <?= !empty($hItem['claimant_confirmed_at']) ? 'Sudah Konfirmasi' : 'Belum Konfirmasi' ?>
              </span>
            </div>
          </div>
        <?php elseif ($reviewNote !== '' && $hStatus !== 'pending'): ?>
          <div class="handover-result-note <?= e($noteClass) ?>">
            <span class="handover-result-note-badge" aria-hidden="true">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6">
                <?php if ($hStatus === 'approved'): ?>
                  <polyline points="20 6 9 17 4 12"></polyline>
                <?php else: ?>
                  <circle cx="12" cy="12" r="9"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>
                <?php endif; ?>
              </svg>
            </span>
            <div>
              <strong>Catatan:</strong> <?= e($reviewNote) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($hasRightCol): ?>
        <div class="handover-side-col">
          <?php if ($hStatus === 'handover_pending'): ?>
            <div class="handover-contact-card">
              <div class="handover-contact-top">
                <div class="handover-contact-item">
                  <span class="handover-contact-label"><?= $isOutgoing ? 'Kontak Pelapor' : 'Nama Pasangan' ?></span>
                  <strong class="handover-contact-text" title="<?= e($partnerName) ?>"><?= e($partnerName) ?></strong>
                </div>
                <div class="handover-contact-item">
                  <span class="handover-contact-label">Email Kampus</span>
                  <div class="handover-contact-value-row">
                    <span class="handover-contact-text" title="<?= e($partnerEmail) ?>"><?= e($partnerEmail ?: '-') ?></span>
                    <?php if ($partnerEmail !== '' && $partnerEmail !== '-'): ?>
                      <button
                        type="button"
                        class="handover-copy-btn"
                        data-copy-text="<?= e($partnerEmail) ?>"
                        aria-label="Salin email <?= e($partnerEmail) ?>"
                        title="Salin email"
                      >
                        <?= $copySvg ?>
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="handover-contact-item">
                <span class="handover-contact-label">No. HP / WhatsApp</span>
                <div class="handover-contact-value-row">
                  <strong class="handover-contact-text font-mono"><?= e($partnerPhone !== '' ? $partnerPhone : 'Tidak dicantumkan') ?></strong>
                  <?php if ($partnerPhone !== ''): ?>
                    <button
                      type="button"
                      class="handover-copy-btn"
                      data-copy-text="<?= e($partnerPhone) ?>"
                      aria-label="Salin nomor <?= e($partnerPhone) ?>"
                      title="Salin nomor WhatsApp"
                    >
                      <?= $copySvg ?>
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <?php if ($evPath !== ''): ?>
              <div class="handover-evidence-tile">
                <div class="handover-evidence-preview">
                  <?php if ($evIsImage): ?>
                    <img src="<?= asset($evPath) ?>" alt="Lampiran <?= e($evName ?: 'Bukti') ?>" decoding="async">
                  <?php else: ?>
                    <span><?= e(strtoupper($evExt ?: 'DOC')) ?></span>
                  <?php endif; ?>
                </div>
                <div class="handover-evidence-info">
                  <span class="handover-quote-kicker">Lampiran Bukti</span>
                  <span class="handover-evidence-name" title="<?= e($evName ?: 'Berkas Bukti') ?>">
                    <?= e($evName ?: 'Berkas Bukti') ?>
                  </span>
                </div>
                <a href="<?= asset($evPath) ?>" target="_blank" rel="noopener" class="btn-tt btn-tt-secondary btn-tt-sm flex-shrink-0">
                  Lihat Lampiran &nearr;
                </a>
              </div>
            <?php endif; ?>
          <?php elseif ($evPath !== ''): ?>
            <div class="handover-evidence-showcase">
              <div class="handover-evidence-showcase-head">
                <span class="handover-quote-kicker">Lampiran Bukti</span>
                <span class="handover-ext-pill"><?= e(strtoupper($evExt ?: 'FILE')) ?></span>
              </div>

              <div class="handover-evidence-stage">
                <?php if ($evIsImage): ?>
                  <img src="<?= asset($evPath) ?>" alt="Lampiran <?= e($evName ?: 'Bukti') ?>" decoding="async">
                <?php else: ?>
                  <div class="upload-preview-pdf-tile p-4">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    <span>BERKAS <?= e(strtoupper($evExt ?: 'DOC')) ?></span>
                  </div>
                <?php endif; ?>
              </div>

              <div class="handover-evidence-fileline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                <span class="handover-evidence-name" title="<?= e($evName ?: 'Berkas Bukti') ?>">
                  <?= e($evName ?: 'Berkas Bukti') ?>
                </span>
              </div>

              <a href="<?= asset($evPath) ?>" target="_blank" rel="noopener" class="btn-tt btn-tt-gold btn-tt-sm">
                Lihat Lampiran &nearr;
              </a>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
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
      <button type="submit" name="action" value="reporter_accept" class="btn-tt btn-tt-navy btn-tt-sm">
        Terima Pengajuan
      </button>
      <button type="submit" name="action" value="reporter_decline" class="btn-tt btn-tt-rose-outline btn-tt-sm">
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
        <button type="submit" name="action" value="confirm_handover" class="btn-tt btn-tt-navy btn-tt-sm">
          Terima Serah Terima
        </button>
      <?php else: ?>
        <span class="small tt-found-text fw-semibold">
          <?= $isOutgoing ? 'Menunggu pelapor mengonfirmasi...' : 'Menunggu pasangan mengonfirmasi...' ?>
        </span>
      <?php endif; ?>
      <button type="submit" name="action" value="decline_handover" class="btn-tt btn-tt-rose-outline btn-tt-sm">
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
        <button type="submit" class="btn-tt btn-tt-rose-outline btn-tt-sm">Batalkan Pengajuan</button>
      </form>
    </div>
  <?php endif; ?>
</article>
