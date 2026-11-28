<?php
$cardReport = $report ?? $item ?? [];
$reportId = (int)($cardReport['id'] ?? 0);
$reportType = (string)($cardReport['report_type'] ?? 'lost');
$reportStatus = (string)($cardReport['status'] ?? 'published');
$primaryImage = !empty($cardReport['primary_image']) ? (string)$cardReport['primary_image'] : 'assets/images/placeholder.svg';
$isUploadedPhoto = str_starts_with(ltrim($primaryImage, '/'), 'uploads/');
$detailUrl = url('/item.php?id=' . $reportId);
?>
<article class="item-card">
  <div class="item-card-media">
    <?= picture_asset(
      $primaryImage,
      (string)($cardReport['title'] ?? 'Barang'),
      'item-card-img ' . ($isUploadedPhoto ? 'item-card-img--photo' : ''),
      ['loading' => 'lazy', 'decoding' => 'async']
    ) ?>
    <div class="item-card-badges">
      <span class="badge-tag <?= $reportType === 'lost' ? 'badge-lost' : 'badge-found' ?>">
        <?= $reportType === 'lost' ? 'HILANG' : 'DITEMUKAN' ?>
      </span>
      <?= status_badge($reportStatus) ?>
    </div>
  </div>

  <div class="item-card-body">
    <div class="item-card-topline">
      <span class="item-card-category"><?= e((string)($cardReport['category_name'] ?? '')) ?></span>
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
