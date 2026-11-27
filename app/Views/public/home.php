<!-- Editorial Hero Spotlight (Persuade & Experience Mode) -->
<section class="hero-spotlight">
  <div class="hero-spotlight-inner">
    <h1 class="hero-title">Temukan kembali yang berharga di kampus.</h1>
    <p class="hero-lead">
      Platform terpadu sivitas akademika untuk melacak, mengamankan, dan mengembalikan barang hilang &amp; temuan secara cepat, aman, dan transparan.
    </p>

    <div class="hero-actions">
      <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-hero btn-hero-lost">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
        Saya Kehilangan Barang
      </a>
      <a href="<?= url('/report-create.php?type=found') ?>" class="btn-hero btn-hero-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        Saya Menemukan Barang
      </a>
    </div>

    <form action="<?= url('/browse.php') ?>" method="GET" class="hero-search-wrapper" role="search">
      <div class="hero-search-capsule">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="hero-search-icon" aria-hidden="true">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="q" class="hero-search-input" placeholder="Cari tumbler, kunci motor, laptop asus, KTM, jaket..." aria-label="Cari barang hilang atau temuan">
        <button type="submit" class="hero-search-btn">
          Cari Barang &rarr;
        </button>
      </div>

      <div class="hero-quick-tags">
        <span>Sering dicari:</span>
        <a href="<?= url('/browse.php?q=KTM') ?>" class="quick-tag-pill">KTM</a>
        <a href="<?= url('/browse.php?q=Kunci+Motor') ?>" class="quick-tag-pill">Kunci Motor</a>
        <a href="<?= url('/browse.php?q=Tumbler') ?>" class="quick-tag-pill">Tumbler</a>
        <a href="<?= url('/browse.php?q=Laptop') ?>" class="quick-tag-pill">Laptop</a>
        <a href="<?= url('/browse.php?q=Dompet') ?>" class="quick-tag-pill">Dompet</a>
        <a href="<?= url('/browse.php?q=Helm') ?>" class="quick-tag-pill">Helm</a>
      </div>
    </form>
  </div>
</section>

<!-- Unified Stats Ribbon -->
<div class="stats-ribbon">
  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
    </div>
    <div>
      <div class="stats-ribbon-num"><?= (int)($stats['total'] ?? 0) ?></div>
      <div class="stats-ribbon-label">Total Laporan Terindeks</div>
    </div>
  </div>

  <div class="stats-ribbon-divider" aria-hidden="true"></div>

  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon stats-ribbon-icon--found">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
    <div>
      <div class="stats-ribbon-num stats-ribbon-num--found"><?= (int)($stats['found'] ?? 0) ?></div>
      <div class="stats-ribbon-label">Barang Temuan di Posko</div>
    </div>
  </div>

  <div class="stats-ribbon-divider" aria-hidden="true"></div>

  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon stats-ribbon-icon--forest">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
    <div>
      <div class="stats-ribbon-num stats-ribbon-num--forest"><?= (int)($stats['returned'] ?? 0) ?></div>
      <div class="stats-ribbon-label">Sukses Dikembalikan</div>
    </div>
  </div>

  <div class="stats-ribbon-divider" aria-hidden="true"></div>

  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon stats-ribbon-icon--forest">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
    </div>
    <div>
      <div class="stats-ribbon-num stats-ribbon-num--compact">Posko Satpam</div>
      <div class="stats-ribbon-label">Verifikasi Aman 24/7</div>
    </div>
  </div>
</div>

<!-- Visual Discovery Grid -->
<section class="mb-5">
  <div class="section-header-row">
    <div>
      <h2 class="section-heading">Laporan &amp; Penemuan Terbaru</h2>
      <p class="section-subheading">Barang yang baru dilaporkan atau berhasil diamankan petugas di posko kampus.</p>
    </div>

    <div class="discovery-filter-tabs" role="tablist" aria-label="Filter jenis laporan">
      <button type="button" class="filter-tab active" data-filter-tab="all" role="tab" aria-selected="true">
        Semua (<?= count($recentReports) ?>)
      </button>
      <button type="button" class="filter-tab" data-filter-tab="lost" role="tab" aria-selected="false">
        Barang Hilang
      </button>
      <button type="button" class="filter-tab" data-filter-tab="found" role="tab" aria-selected="false">
        Barang Temuan
      </button>
      <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
        Katalog Lengkap &rarr;
      </a>
    </div>
  </div>

  <?php if (!empty($recentReports)): ?>
    <div class="discovery-grid" id="discovery-grid">
      <?php foreach ($recentReports as $rep): ?>
        <div class="discovery-card-item" data-filter-item data-type="<?= e($rep['report_type']) ?>">
          <?php
          $report = $rep;
          require dirname(__DIR__) . '/components/item-card.php';
          ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-3">
      <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary">
        Jelajahi Seluruh Katalog Barang (<?= (int)($stats['total'] ?? 0) ?> Laporan) &rarr;
      </a>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-state-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      </div>
      <h3 class="empty-state-title">Belum Ada Laporan Aktif</h3>
      <p class="empty-state-desc">Jadilah yang pertama melaporkan barang hilang atau penemuan di lingkungan kampus.</p>
      <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-primary btn-tt-sm">Buat Laporan Pertama</a>
    </div>
  <?php endif; ?>
</section>

<!-- 3-Step Trust Protocol -->
<section class="mb-5">
  <div class="text-center mb-4">
    <h2 class="section-heading">Protokol Rekonsiliasi Aman</h2>
    <p class="section-subheading mx-auto">
      Dirancang untuk melindungi privasi sivitas akademika dan mencegah klaim kepemilikan palsu.
    </p>
  </div>

  <div class="protocol-grid">
    <article class="protocol-card">
      <div class="protocol-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
      </div>
      <h3 class="protocol-title">1. Proteksi Detail Khusus</h3>
      <p class="protocol-desc">
        Penemu barang mencatat detail unik (stiker tersembunyi, nomor seri, isi dompet) yang otomatis disembunyikan dari publik untuk mencegah klaim tanpa bukti.
      </p>
    </article>

    <article class="protocol-card">
      <div class="protocol-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
      </div>
      <h3 class="protocol-title">2. Validasi Identitas Sivitas</h3>
      <p class="protocol-desc">
        Pemilik asli mengajukan klaim dengan mendeskripsikan ciri khusus tersebut secara mandiri dan diverifikasi bersama kartu mahasiswa atau identitas resmi kampus.
      </p>
    </article>

    <article class="protocol-card">
      <div class="protocol-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
      </div>
      <h3 class="protocol-title">3. Pengambilan di Posko Terpadu</h3>
      <p class="protocol-desc">
        Serah terima barang difasilitasi langsung di Posko Satpam Gedung Rektorat Lt. 1 dengan pencatatan riwayat status digital untuk akuntabilitas penuh.
      </p>
    </article>
  </div>
</section>

<!-- Community Stream & Physical Security Hub -->
<div class="row g-4 mb-4">
  <div class="col-12 col-lg-7">
    <div class="surface-card h-100">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          Aktivitas Terkini Sivitas
        </h2>
        <span class="status-chip chip-published font-mono">LIVE STREAM</span>
      </div>

      <div class="surface-card-body">
        <?php if (!empty($recentActivities)): ?>
          <?php foreach ($recentActivities as $act): ?>
            <div class="activity-stream-item">
              <span class="activity-stream-dot" aria-hidden="true"></span>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                  <a href="<?= url('/item.php?id=' . (int)$act['report_id']) ?>" class="fw-bold text-dark text-decoration-none font-display">
                    <?= e($act['report_title']) ?>
                  </a>
                  <?= status_badge((string)$act['new_status']) ?>
                </div>
                <div class="d-flex align-items-center gap-2 tt-subtle font-mono small">
                  <span>#<?= e($act['reference_code']) ?></span>
                  <span aria-hidden="true">&bull;</span>
                  <span><?= format_datetime($act['created_at']) ?></span>
                </div>
                <?php if (!empty($act['note'])): ?>
                  <div class="tt-muted small mt-1"><?= e($act['note']) ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="empty-state">
            <h3 class="empty-state-title">Belum Ada Aktivitas Publik</h3>
            <p class="empty-state-desc mb-0">Log pembaruan status barang publik akan muncul secara kronologis di sini.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="surface-card h-100">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          Posko Terpadu &amp; Layanan
        </h2>
        <span class="badge-tag badge-found">VERIFIKASI RESMI</span>
      </div>

      <div class="surface-card-body">
        <h3 class="h6 fw-bold font-display mb-2">Lokasi Serah Terima Fisik</h3>
        <p class="tt-muted small mb-3">
          <strong>Ruang Pengamanan &amp; Satpam Terpadu</strong><br>
          Gedung Rektorat Lt. 1, Sayap Timur<br>
          Kampus Utama
        </p>

        <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom tt-muted small">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          <span>Jam Layanan: <strong>Senin &ndash; Jumat, 07.30 &ndash; 17.00 WIB</strong></span>
        </div>

        <p class="tt-muted small mb-4">
          Membawa kartu tanda mahasiswa (KTM) atau KTP asli saat proses verifikasi dan serah terima barang di posko.
        </p>

        <div class="d-flex gap-2 flex-wrap">
          <a href="<?= url('/browse.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm flex-grow-1">
            Cari di Katalog
          </a>
          <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-primary btn-tt-sm flex-grow-1">
            Buat Laporan Baru
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
