<?php
$recentList = $recentReports ?? [];
$lostCount = count(array_filter($recentList, fn($i) => ($i['report_type'] ?? '') === 'lost'));
$foundCount = count(array_filter($recentList, fn($i) => ($i['report_type'] ?? '') === 'found'));
$activityList = $recentActivities ?? [];
?>

<!-- 1. Atmospheric Mixed-Media Collage Hero -->
<section class="collage-stage" aria-label="Panggung Pencarian Barang Kampus">
  <!-- Plane 2: Distant Layered Alpine Ridges & Sunset Cumulus Clouds Behind Mount Bromo -->
  <div class="collage-distant-peaks-wrap" aria-hidden="true">
    <?= picture_asset('images/collage/scenery-clouds.png', '', 'collage-sunset-clouds collage-sunset-clouds--left', [
      'decoding' => 'sync',
      'fetchpriority' => 'high',
    ]) ?>
    <?= picture_asset('images/collage/scenery-clouds.png', '', 'collage-sunset-clouds collage-sunset-clouds--right', [
      'decoding' => 'sync',
      'fetchpriority' => 'high',
    ]) ?>
    <?= picture_asset('images/collage/scenery-peaks.png', '', 'collage-distant-peaks', [
      'decoding' => 'sync',
      'fetchpriority' => 'high',
    ]) ?>
  </div>

  <!-- Plane 3: Cutout Mount Caldera Skyline + Sunlit Indonesian Campus Ridge -->
  <div class="collage-horizon-wrap" aria-hidden="true">
    <?= picture_asset('images/collage/campus-horizon.png', '', 'collage-horizon-backdrop', [
      'decoding' => 'sync',
      'fetchpriority' => 'high',
    ]) ?>
    <?= picture_asset('images/collage/campus-ridge.png', '', 'collage-campus-ridge', [
      'decoding' => 'sync',
      'fetchpriority' => 'high',
    ]) ?>
    <div class="collage-horizon-fade"></div>
  </div>

  <!-- Plane 4: Atmospheric Mist Bridge Layers -->
  <?= picture_asset('images/collage/mist-upper-back.png', '', 'collage-mist-upper-back', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
  ]) ?>
  <?= picture_asset('images/collage/mist-back.png', '', 'collage-mist-back', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
    'fetchpriority' => 'high',
  ]) ?>

  <!-- Plane 5: Crisp Grounded Cutouts & Mist Transition -->
  <?= picture_asset('images/collage/mist-upper-front.png', '', 'collage-mist-upper-front', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
  ]) ?>
  <?= picture_asset('images/collage/mist-front.png', '', 'collage-mist-front', [
    'aria-hidden' => 'true',
    'decoding' => 'sync',
    'fetchpriority' => 'high',
  ]) ?>

  <div class="collage-stage-mid-objs" aria-hidden="true">
    <figure class="collage-obj-slot collage-obj-slot--wallet">
      <?= picture_asset('images/cutouts/wallet.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '12',
        'data-base-rotate' => '-14deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--sunglasses">
      <?= picture_asset('images/cutouts/sunglasses.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '14',
        'data-base-rotate' => '8deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
  </div>

  <!-- Plane 7: Crisp Figma-Aligned Perimeter Cutouts Facing Center -->
  <div class="collage-stage-fg-objs" aria-hidden="true">
    <figure class="collage-obj-slot collage-obj-slot--headphones">
      <?= picture_asset('images/cutouts/headphones.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '-18',
        'data-base-rotate' => '-10deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--behind-tumbler">
      <?= picture_asset('images/cutouts/tumbler.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '12',
        'data-base-rotate' => '16deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--backpack">
      <?= picture_asset('images/cutouts/backpack.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '-14',
        'data-base-rotate' => '-4deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--laptop">
      <?= picture_asset('images/cutouts/laptop.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '16',
        'data-base-rotate' => '-4deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--behind-watch">
      <?= picture_asset('images/cutouts/smartwatch.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '14',
        'data-base-rotate' => '-10deg',
        'decoding' => 'sync',
        'fetchpriority' => 'high',
      ]) ?>
    </figure>
    <figure class="collage-obj-slot collage-obj-slot--iphone">
      <?= picture_asset('images/cutouts/iphone.png', '', 'collage-obj collage-obj--fav', [
        'data-parallax-depth' => '-15',
        'data-base-rotate' => '-10deg',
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

<!-- Handover Bridge Seam: Rich Dusk Horizon, Mountain Peaks, Campus Bell Tower & Exchanging Hands -->
<section class="handover-seam" aria-label="Serah Terima Lost and Claim Kampus">
  <?= picture_asset('images/collage/handover-clouds-bg.png', '', 'handover-clouds-bg', [
    'aria-hidden' => 'true',
    'loading'     => 'lazy',
    'decoding'    => 'async',
  ]) ?>
  <div class="handover-seam-scenery" aria-hidden="true">
    <?= picture_asset('images/collage/scenery-clouds.png', '', 'handover-scenery-clouds handover-scenery-clouds--left', [
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]) ?>
    <?= picture_asset('images/collage/scenery-clouds.png', '', 'handover-scenery-clouds handover-scenery-clouds--right', [
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]) ?>
    <?= picture_asset('images/collage/scenery-peaks.png', '', 'handover-scenery-peaks', [
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]) ?>
    <?= picture_asset('images/collage/campus-horizon.png', '', 'handover-scenery-ridge-left', [
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]) ?>
    <?= picture_asset('images/collage/campus-ridge.png', '', 'handover-scenery-campus', [
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]) ?>
  </div>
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

  <!-- 3. Liquid-Morph Protocol Card & Instrument Ledger Activity Feed -->
  <section class="mosaic-story-spread" aria-label="Protokol Keamanan dan Aktivitas Terkini">
    <div class="collage-manifest-card" data-reveal="left">
      <div class="protocol-liquid-bg" aria-hidden="true">
        <span class="protocol-liquid-blob protocol-liquid-blob--1"></span>
        <span class="protocol-liquid-blob protocol-liquid-blob--2"></span>
        <span class="protocol-liquid-blob protocol-liquid-blob--3"></span>
      </div>

      <div class="protocol-glasses-slot" aria-hidden="true">
        <?= picture_asset('images/cutouts/protocol_glasses.png', '', 'protocol-glasses-img', ['decoding' => 'async', 'loading' => 'lazy']) ?>
      </div>

      <div class="protocol-padlock-slot" aria-hidden="true">
        <?= picture_asset('images/cutouts/protocol_padlock.png', '', 'protocol-padlock-img', ['decoding' => 'async', 'loading' => 'lazy']) ?>
      </div>

      <div class="protocol-card-head">
        <span class="protocol-eyebrow">Protokol Keamanan Klaim</span>
        <h2 class="h3 fw-bold mb-1 font-display">Protokol Verifikasi Bukti Rahasia</h2>
        <p class="protocol-card-lead mb-0">
          Pengamanan berlapis agar barang hanya kembali ke pemilik asli, bukan pengaku sepihak.
        </p>
      </div>

      <ol class="protocol-ledger-list">
        <li class="protocol-ledger-item">
          <span class="protocol-step-badge protocol-step-badge--1" aria-hidden="true">01</span>
          <div>
            <div class="protocol-ledger-title">Isolasi Ciri Rahasia</div>
            <p class="protocol-ledger-desc">Isi dompet, wallpaper HP, atau nomor seri disembunyikan dari publik &amp; hanya dilihat pembuat laporan + admin.</p>
          </div>
        </li>
        <li class="protocol-ledger-item">
          <span class="protocol-step-badge protocol-step-badge--2" aria-hidden="true">02</span>
          <div>
            <div class="protocol-ledger-title">Pencocokan &amp; Klaim Terbukti</div>
            <p class="protocol-ledger-desc">Pemohon wajib menuliskan ciri rahasia yang akurat dan mengunggah bukti kepemilikan saat mengajukan klaim.</p>
          </div>
        </li>
        <li class="protocol-ledger-item">
          <span class="protocol-step-badge protocol-step-badge--3" aria-hidden="true">03</span>
          <div>
            <div class="protocol-ledger-title">Serah Terima Wajib KTM Asli</div>
            <p class="protocol-ledger-desc">Admin memverifikasi kecocokan terlebih dahulu sebelum serah terima langsung di Posko Satpam Rektorat Lt. 1.</p>
          </div>
        </li>
      </ol>

      <div class="protocol-card-foot">
        <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-sun btn-tt-sm">Jelajahi Semua Laporan &rarr;</a>
      </div>
    </div>

    <div class="surface-card activity-feed-card mb-0" data-reveal="right" data-reveal-delay="1">
      <div class="surface-card-header">
        <div>
          <h2 class="surface-card-title">Aktivitas Posko Terkini</h2>
          <p class="tt-muted small mb-0">Log pergerakan &amp; lokasi laporan terbaru</p>
        </div>
        <span class="activity-live-pill">
          <span class="activity-live-dot" aria-hidden="true"></span>
          Terkini
        </span>
      </div>
      <div class="surface-card-body activity-feed-body">
        <?php if (!empty($activityList)): ?>
          <div class="activity-ledger-list">
            <?php foreach ($activityList as $act): ?>
              <?php
                $actType = (string)($act['report_type'] ?? 'lost');
                $actStatus = (string)($act['new_status'] ?? 'published');
                $dotTone = $actStatus === 'returned' ? 'returned' : ($actType === 'found' ? 'found' : 'lost');
                $locText = trim((string)($act['location_name'] ?? ''));
                $bldText = trim((string)($act['location_building'] ?? ''));
                $thumbPath = trim((string)($act['primary_image'] ?? ''));
                if ($thumbPath === '') {
                    $thumbPath = 'assets/images/placeholder.svg';
                }
              ?>
              <a href="<?= url('/item.php?id=' . (int)$act['report_id']) ?>" class="activity-ledger-row">
                <div class="activity-ledger-thumb-wrap">
                  <?= picture_asset($thumbPath, '', 'activity-ledger-thumb', ['decoding' => 'async', 'loading' => 'lazy']) ?>
                  <span class="activity-ledger-dot activity-ledger-dot--<?= $dotTone ?>" aria-hidden="true"></span>
                </div>

                <div class="activity-ledger-main">
                  <div class="activity-ledger-title text-truncate">
                    <?= e($act['report_title'] ?? ('Laporan #' . (int)$act['report_id'])) ?>
                  </div>
                  <?php if ($locText !== ''): ?>
                    <div class="activity-ledger-loc">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                      <span class="text-truncate"><?= e($locText) ?><?= $bldText !== '' ? ' &bull; ' . e($bldText) : '' ?></span>
                    </div>
                  <?php endif; ?>
                  <div class="activity-ledger-meta text-truncate">
                    #<?= e($act['reference_code'] ?? '') ?> &bull; <?= format_datetime($act['created_at']) ?>
                  </div>
                </div>

                <div class="activity-ledger-rail">
                  <span class="badge-tag <?= $actStatus === 'returned' ? 'badge-returned' : ($actStatus === 'claim_pending' ? 'badge-pending' : 'badge-neutral') ?>">
                    <?= e(status_label($actStatus)) ?>
                  </span>
                  <span class="activity-ledger-type activity-ledger-type--<?= $actType ?>">
                    <?= $actType === 'lost' ? 'Barang Hilang' : 'Barang Temuan' ?>
                  </span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="tt-muted small mb-0">Belum ada aktivitas posko publik terbaru.</p>
        <?php endif; ?>

        <div class="activity-feed-foot">
          <a href="<?= url('/map.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Peta Lokasi Kampus</a>
          <a href="<?= url('/browse.php') ?>" class="tt-link-primary small">Semua Katalog &rarr;</a>
        </div>
      </div>
    </div>
  </section>
</div>
