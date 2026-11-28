<?php
$recentList = $recentReports ?? [];
$lostCount = count(array_filter($recentList, fn($i) => ($i['report_type'] ?? '') === 'lost'));
$foundCount = count(array_filter($recentList, fn($i) => ($i['report_type'] ?? '') === 'found'));
$activityList = $recentActivities ?? [];
?>

<!-- 1. Atmospheric Mixed-Media Collage Hero -->
<section class="collage-stage" aria-label="Panggung Pencarian Barang Kampus">
  <!-- Plane 2: Objects Partially Occluded Behind Volcanic Ridges (Center-Facing Light) -->
  <div class="collage-stage-bg-objs" aria-hidden="true">
    <figure class="collage-obj-slot collage-obj-slot--behind-tumbler">
      <?= picture_asset('images/cutouts/tumbler.png', '', 'collage-obj', [
        'data-parallax-depth' => '12',
        'data-base-rotate' => '10deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--behind-watch">
      <?= picture_asset('images/cutouts/smartwatch.png', '', 'collage-obj', [
        'data-parallax-depth' => '14',
        'data-base-rotate' => '-10deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
  </div>

  <!-- Plane 3: Cutout Mount Bromo Caldera Skyline -->
  <div class="collage-horizon-wrap" aria-hidden="true">
    <?= picture_asset('images/collage/campus-horizon.png', '', 'collage-horizon-backdrop', [
      'decoding' => 'sync',
      'fetchpriority' => 'high',
    ]) ?>
    <div class="collage-horizon-fade"></div>
  </div>

  <!-- Plane 4: Back Alpine Mist Cloud Layers (Upper Wings + Lower Valley Behind KTM, Wallet & Sunglasses) -->
  <?= picture_asset('images/collage/mist-upper-back.png', '', 'collage-mist-upper-back', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
  ]) ?>
  <?= picture_asset('images/collage/mist-back.png', '', 'collage-mist-back', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
    'fetchpriority' => 'high',
  ]) ?>

  <!-- Plane 5: Midground Cutouts Partially Veiled by Mist (KTM, Wallet & Sunglasses) -->
  <div class="collage-stage-mid-objs" aria-hidden="true">
    <figure class="collage-obj-slot collage-obj-slot--ktm">
      <?= picture_asset('images/cutouts/ktm_lanyard.png', '', 'collage-obj', [
        'data-parallax-depth' => '-15',
        'data-base-rotate' => '-9deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--wallet">
      <?= picture_asset('images/cutouts/wallet.png', '', 'collage-obj', [
        'data-parallax-depth' => '12',
        'data-base-rotate' => '-8deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--sunglasses">
      <?= picture_asset('images/cutouts/sunglasses.png', '', 'collage-obj', [
        'data-parallax-depth' => '14',
        'data-base-rotate' => '7deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
  </div>

  <!-- Plane 6: Seamless Front Cloud Veils (Upper Wings on Tumbler/KTM & Two-Way Bridge Seam) -->
  <?= picture_asset('images/collage/mist-upper-front.png', '', 'collage-mist-upper-front', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
  ]) ?>
  <?= picture_asset('images/collage/mist-front.png', '', 'collage-mist-front', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
    'fetchpriority' => 'high',
  ]) ?>

  <!-- Plane 7: Zero-Overlap Poker-Dealt Side Objects Facing Light from `titiktemu` -->
  <div class="collage-stage-fg-objs" aria-hidden="true">
    <figure class="collage-obj-slot collage-obj-slot--headphones">
      <?= picture_asset('images/cutouts/headphones.png', '', 'collage-obj', [
        'data-parallax-depth' => '-18',
        'data-base-rotate' => '-8deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--notebook">
      <?= picture_asset('images/cutouts/notebook.png', '', 'collage-obj', [
        'data-parallax-depth' => '-14',
        'data-base-rotate' => '-12deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--keys">
      <?= picture_asset('images/cutouts/smartkeys.png', '', 'collage-obj', [
        'data-parallax-depth' => '-16',
        'data-base-rotate' => '8deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--laptop">
      <?= picture_asset('images/cutouts/laptop.png', '', 'collage-obj', [
        'data-parallax-depth' => '16',
        'data-base-rotate' => '-6deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--earbuds">
      <?= picture_asset('images/cutouts/earbuds.png', '', 'collage-obj', [
        'data-parallax-depth' => '-20',
        'data-base-rotate' => '-8deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
  </div>

  <div class="collage-stage-inner">
    <div class="collage-wordmark-wrap">
      <h1 class="collage-wordmark hero-title">titik<span class="collage-dot">temu</span></h1>
    </div>

    <p class="collage-lead hero-lead">
      Temukan kembali yang berharga di kampus &mdash; ciri khusus rahasia terlindungi hingga serah terima di posko.
    </p>

    <div class="collage-action-deck">
      <form action="<?= url('/browse.php') ?>" method="GET" class="collage-search-bar" role="search">
        <input
          type="text"
          name="q"
          class="collage-search-input"
          placeholder="Cari tumbler, headphone, dompet, KTM, atau #TT-2026..."
          aria-label="Cari barang hilang atau temuan"
        >
        <button type="submit" class="btn-tt btn-tt-dark">Cari Barang &rarr;</button>
      </form>

      <div class="collage-cta-row">
        <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-lost">
          + Saya Kehilangan Barang
        </a>
        <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tt btn-tt-sun">
          + Saya Menemukan Barang
        </a>
      </div>

      <div class="collage-tag-strip">
        <span class="collage-tag-label">Pencarian Populer</span>
        <?php foreach (['KTM', 'Kunci', 'Tumbler', 'Laptop', 'Dompet', 'Headphone'] as $tag): ?>
          <a href="<?= url('/browse.php?q=' . urlencode($tag)) ?>" class="collage-quick-tag"><?= e($tag) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Handover Bridge Seam: Rich Dusk Horizon, Halftone Sky, Clouds & Exchanging Hands -->
<section class="handover-seam" aria-label="Serah Terima Lost and Claim Kampus">
  <?= picture_asset('images/collage/handover-clouds-bg.png', '', 'handover-clouds-bg', [
    'aria-hidden' => 'true',
    'loading'     => 'lazy',
    'decoding'    => 'async',
  ]) ?>
  <div class="handover-seam-stage" data-reveal="handover">
    <?= picture_asset('images/cutouts/handover_tumbler.png', 'Dua tangan menyerahkan dan menerima tumbler sebagai simbol rekonsiliasi Lost and Found TitikTemu', 'handover-seam-img', [
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]) ?>
  </div>
  <?= picture_asset('images/collage/handover-mist-veil.png', '', 'handover-mist-veil', [
    'aria-hidden' => 'true',
    'loading'     => 'lazy',
    'decoding'    => 'async',
  ]) ?>
</section>

<!-- Anchored Operational Stats Bar (Below Handover Hands) -->
<section class="stats-ribbon" aria-label="Statistik Portal TitikTemu">
  <div class="stats-ribbon-inner">
    <div class="stat-tile-inline">
      <div class="stat-tile-badge" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
      </div>
      <div>
        <div class="stat-tile-val"><?= (int)($stats['total'] ?? 0) ?></div>
        <div class="stat-tile-lbl">Laporan Terindeks</div>
      </div>
    </div>

    <div class="stat-tile-inline">
      <div class="stat-tile-badge" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
      <div>
        <div class="stat-tile-val"><?= (int)($stats['found'] ?? 0) ?></div>
        <div class="stat-tile-lbl">Barang di Posko</div>
      </div>
    </div>

    <div class="stat-tile-inline">
      <div class="stat-tile-badge" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
      </div>
      <div>
        <div class="stat-tile-val"><?= (int)($stats['returned'] ?? 0) ?></div>
        <div class="stat-tile-lbl">Sudah Dikembalikan</div>
      </div>
    </div>

    <div class="stat-tile-inline">
      <div class="stat-tile-badge" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
      </div>
      <div>
        <div class="stat-tile-val">Rektorat Lt. 1</div>
        <div class="stat-tile-lbl">Posko Satpam 24/7</div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Lower Daylight Registry Canvas: Mosaic Grid + Protocol & Live Audit -->
<div class="app-container">
  <?php require dirname(__DIR__) . '/components/alert.php'; ?>

  <section aria-label="Mozaik Laporan Barang Terbaru">
    <div class="section-header-row" data-reveal="up">
      <div>
        <h2 class="section-heading">Mozaik Barang Hilang &amp; Temuan</h2>
        <p class="section-subheading">
          Arsip visual benda nyata yang dilaporkan mahasiswa dan petugas posko kampus.
        </p>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="discovery-filter-tabs" role="group" aria-label="Saring jenis laporan">
          <button type="button" class="filter-tab active" data-filter-tab="all" aria-pressed="true">
            Semua (<?= count($recentList) ?>)
          </button>
          <button type="button" class="filter-tab" data-filter-tab="lost" aria-pressed="false">
            Hilang (<?= $lostCount ?>)
          </button>
          <button type="button" class="filter-tab" data-filter-tab="found" aria-pressed="false">
            Temuan (<?= $foundCount ?>)
          </button>
        </div>
        <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Katalog Lengkap &rarr;</a>
      </div>
    </div>

    <?php if (!empty($recentList)): ?>
      <div class="mosaic-grid">
        <?php foreach ($recentList as $idx => $item): ?>
          <?php $slotClass = $idx < 2 ? 'mosaic-slot--featured' : ''; ?>
          <div
            class="mosaic-slot <?= $slotClass ?> discovery-card-item"
            data-filter-item
            data-filter-type="<?= e((string)$item['report_type']) ?>"
            data-reveal="up"
            data-reveal-delay="<?= ($idx % 3) + 1 ?>"
          >
            <?php $report = $item; require dirname(__DIR__) . '/components/item-card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state mb-5">
        <h3 class="h5 fw-bold mb-1">Belum Ada Laporan Publik</h3>
        <p class="tt-muted small mb-3">Jadilah yang pertama melaporkan barang hilang atau temuan di lingkungan kampus.</p>
        <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tt btn-tt-primary btn-tt-sm">+ Lapor Barang Temuan</a>
      </div>
    <?php endif; ?>
  </section>

  <!-- 3. Mixed-Media Protocol Ledger & Live Activity -->
  <section class="mosaic-story-spread" aria-label="Protokol Keamanan dan Aktivitas Terkini">
    <div class="collage-manifest-card" data-reveal="left">
      <div>
        <h2 class="h3 fw-bold mb-2">Protokol Verifikasi Bukti Rahasia</h2>
        <p class="small mb-4">Dirancang untuk melindungi pemilik sah dan mencegah klaim sepihak di lingkungan kampus.</p>

        <ol class="protocol-ledger-list">
          <li class="protocol-ledger-item">
            <div class="protocol-ledger-title">1. Isolasi Ciri Khusus Rahasia</div>
            <p class="protocol-ledger-desc">Detail sensitif (isi dompet, wallpaper layar, nomor seri, stiker tersembunyi) disembunyikan otomatis dari katalog publik.</p>
          </li>
          <li class="protocol-ledger-item">
            <div class="protocol-ledger-title">2. Pencocokan &amp; Klaim Terbukti</div>
            <p class="protocol-ledger-desc">Sistem mencocokkan laporan kehilangan yang sepadan; pemohon mengunggah bukti kepemilikan dan menautkan laporannya.</p>
          </li>
          <li class="protocol-ledger-item">
            <div class="protocol-ledger-title">3. Serah Terima Fisik Posko Terpadu</div>
            <p class="protocol-ledger-desc">Administrator memverifikasi klaim secara atomik sebelum serah terima bersama KTM asli di Gedung Rektorat Lt. 1.</p>
          </li>
        </ol>
      </div>

      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2">
        <span class="small font-mono">Senin–Jumat, 07.30–17.00 WIB</span>
        <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-sun btn-tt-sm">Jelajahi Semua Laporan &rarr;</a>
      </div>
    </div>

    <div class="surface-card mb-0" data-reveal="right" data-reveal-delay="1">
      <div class="surface-card-header">
        <h2 class="surface-card-title">Aktivitas Posko Terkini</h2>
        <span class="badge-tag badge-neutral">Live Audit</span>
      </div>
      <div class="surface-card-body">
        <?php if (!empty($activityList)): ?>
          <ul class="status-timeline">
            <?php foreach ($activityList as $act): ?>
              <li class="status-timeline-item">
                <span class="status-timeline-dot" aria-hidden="true"></span>
                <div class="flex-grow-1 min-w-0">
                  <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                    <span class="status-timeline-title text-truncate min-w-0"><?= e($act['report_title'] ?? ('Laporan #' . (int)$act['report_id'])) ?></span>
                    <span class="badge-tag badge-neutral flex-shrink-0"><?= e(status_label((string)$act['new_status'])) ?></span>
                  </div>
                  <div class="status-timeline-meta">#<?= e($act['reference_code'] ?? '') ?> &bull; <?= format_datetime($act['created_at']) ?></div>
                  <?php if (!empty($act['note'])): ?>
                    <div class="status-timeline-note"><?= e($act['note']) ?></div>
                  <?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="tt-muted small mb-0">Belum ada riwayat transisi status publik.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>
