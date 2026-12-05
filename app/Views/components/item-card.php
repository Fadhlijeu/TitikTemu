<?php
$cardReport = $report ?? $item ?? [];
$reportId = (int)($cardReport['id'] ?? 0);
$reportType = (string)($cardReport['report_type'] ?? 'lost');
$reportStatus = (string)($cardReport['status'] ?? 'published');
$isHistorical = in_array($reportStatus, ['returned', 'resolved'], true);
$primaryImage = !empty($cardReport['primary_image']) ? (string)$cardReport['primary_image'] : 'assets/images/placeholder.svg';
$isUploadedPhoto = str_starts_with(ltrim($primaryImage, '/'), 'uploads/');
$detailUrl = url('/item.php?id=' . $reportId);
?>
<article class="item-card <?= $isHistorical ? 'item-card--historical' : '' ?>">
  <div class="item-card-media <?= $isHistorical ? 'item-card-media--historical' : '' ?>">
    <?= picture_asset(
      $primaryImage,
      (string)($cardReport['title'] ?? 'Barang'),
      'item-card-img ' . ($isUploadedPhoto ? 'item-card-img--photo' : ''),
      ['loading' => 'lazy', 'decoding' => 'async']
    ) ?>
    <?php if (!$isHistorical): ?>
      <div class="item-card-badges">
        <span class="badge-tag <?= $reportType === 'lost' ? 'badge-lost' : 'badge-found' ?>">
          <?php if ($reportType === 'lost'): ?>
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            BARANG HILANG
          <?php else: ?>
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            BARANG TEMUAN
          <?php endif; ?>
        </span>
        <?= status_badge($reportStatus) ?>
      </div>
    <?php else: ?>
      <div class="item-returned-watermark" role="img" aria-label="Sudah Dikembalikan">
        <span class="item-returned-stamp">SUDAH DIKEMBALIKAN</span>
      </div>
    <?php endif; ?>
  </div>

  <div class="item-card-body">
    <div class="item-card-topline">
      <span class="item-card-category">
        <?php if ($isHistorical): ?>
          <?= $reportType === 'lost' ? 'ARSIP HILANG &bull; ' : 'ARSIP TEMUAN &bull; ' ?>
        <?php endif; ?>
        <?= e((string)($cardReport['category_name'] ?? '')) ?>
      </span>
      <span class="item-card-date"><?= e(format_date($cardReport['event_date'] ?? null)) ?></span>
    </div>

    <h3 class="item-card-title">
      <a href="<?= $detailUrl ?>" class="item-card-title-link"><?= e((string)($cardReport['title'] ?? '')) ?></a>
    </h3>

    <div class="item-card-location">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
      <span><?= e((string)($cardReport['location_name'] ?? '')) ?></span>
    </div>

    <p class="item-card-desc"><?= e((string)($cardReport['description'] ?? '')) ?></p>

    <div class="item-card-footer">
      <span class="item-card-ref">#<?= e((string)($cardReport['reference_code'] ?? '')) ?></span>
      <a href="<?= $detailUrl ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Lihat Detail &rarr;</a>
    </div>
  </div>
</article>
