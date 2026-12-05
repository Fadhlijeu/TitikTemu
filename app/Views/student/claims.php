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
  <div class="surface-card-body <?= !empty($incomingHandovers) ? 'surface-card-body--well' : '' ?>">
    <?php if (!empty($incomingHandovers)): ?>
      <div class="d-flex flex-column gap-3">
        <?php
        $handoverMode = 'incoming';
        $returnTo = '/claims.php';
        foreach ($incomingHandovers as $handoverItem) {
            require dirname(__DIR__) . '/components/handover-card.php';
        }
        ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3 class="empty-state-title">Belum Ada Pengajuan Masuk</h3>
        <p class="empty-state-desc mb-0">Ketika mahasiswa lain mengajukan klaim atau melaporkan telah menemukan barang Anda, pengajuannya akan muncul di sini.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Section 2: Outgoing Requests Submitted by Current User (Unified Clean Cards) -->
<section class="surface-card mb-4" aria-label="Pengajuan klaim dan penemuan yang saya ajukan">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">Pengajuan Klaim &amp; Penemuan yang Saya Ajukan</h2>
    <span class="badge-tag badge-neutral font-mono"><?= count($claims) ?> Pengajuan</span>
  </div>
  <div class="surface-card-body <?= !empty($claims) ? 'surface-card-body--well' : '' ?>">
    <?php if (!empty($claims)): ?>
      <div class="d-flex flex-column gap-3">
        <?php
        $handoverMode = 'outgoing';
        $returnTo = '/claims.php';
        foreach ($claims as $handoverItem) {
            require dirname(__DIR__) . '/components/handover-card.php';
        }
        ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3 class="empty-state-title">Belum Ada Pengajuan Klaim atau Penemuan</h3>
        <p class="empty-state-desc">Anda belum pernah mengajukan klaim kepemilikan maupun melaporkan penemuan atas barang di katalog.</p>
        <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-primary btn-tt-sm">Lihat Katalog Kampus</a>
      </div>
    <?php endif; ?>
  </div>
</section>
