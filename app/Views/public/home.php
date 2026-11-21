<!-- ============================================================================
     Editorial Hero Spotlight (Persuade & Experience Mode)
     Crafted per Impeccable Craft Floor & Emil Kowalski Design Engineering
     ============================================================================ -->
<section class="hero-spotlight">
  <div class="hero-spotlight-inner">
    <h1 class="hero-title">Temukan kembali yang berharga di kampus.</h1>
    <p class="hero-lead">
      Platform terpadu sivitas akademika untuk melacak, mengamankan, dan mengembalikan barang hilang &amp; temuan secara cepat, aman, dan transparan.
    </p>

    <!-- Dual Primary Action CTAs -->
    <div class="hero-actions">
      <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-hero btn-hero-lost">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
        Saya Kehilangan Barang
      </a>
      <a href="<?= url('/report-create.php?type=found') ?>" class="btn-hero btn-hero-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        Saya Menemukan Barang
      </a>
    </div>

    <!-- Elevated Search Capsule -->
    <form action="<?= url('/browse.php') ?>" method="GET" class="hero-search-wrapper">
      <div class="hero-search-capsule">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="hero-search-icon">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="q" class="hero-search-input" placeholder="Cari tumbler corkcicle, kunci motor, laptop asus, KTM, jaket...">
        <button type="submit" class="hero-search-btn">
          Cari Barang &rarr;
        </button>
      </div>

      <!-- Quick Category Suggestion Tags -->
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

<!-- ============================================================================
     Unified Stats Ribbon (Replaces Clunky Bento Metric Boxes)
     ============================================================================ -->
<div class="stats-ribbon">
  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon" style="background: var(--tt-surface-muted); color: var(--tt-ink);">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
    </div>
    <div>
      <div class="stats-ribbon-num"><?= $stats['total'] ?></div>
      <div class="stats-ribbon-label">Total Laporan Terindeks</div>
    </div>
  </div>

  <div class="stats-ribbon-divider"></div>

  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon" style="background: var(--tt-found-bg); color: var(--tt-found-accent);">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
    <div>
      <div class="stats-ribbon-num" style="color: var(--tt-found-accent);"><?= $stats['found'] ?></div>
      <div class="stats-ribbon-label">Barang Temuan di Posko</div>
    </div>
  </div>

  <div class="stats-ribbon-divider"></div>

  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon" style="background: var(--tt-forest-subtle); color: var(--tt-forest);">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
    <div>
      <div class="stats-ribbon-num" style="color: var(--tt-forest);"><?= $stats['returned'] ?></div>
      <div class="stats-ribbon-label">Sukses Dikembalikan</div>
    </div>
  </div>

  <div class="stats-ribbon-divider"></div>

  <div class="stats-ribbon-item">
    <div class="stats-ribbon-icon" style="background: var(--tt-surface-muted); color: var(--tt-forest);">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
    </div>
    <div>
      <div class="stats-ribbon-num" style="font-size: 1.25rem; font-weight: 700; color: var(--tt-forest);">Posko Satpam</div>
      <div class="stats-ribbon-label">Verifikasi Aman 24/7</div>
    </div>
  </div>
</div>

<!-- ============================================================================
     Visual Discovery Grid (Replaces Raw Database Table with Product Cards)
     ============================================================================ -->
<section class="mb-5">
  <div class="section-header-row">
    <div>
      <h2 class="section-heading">Laporan &amp; Penemuan Terbaru</h2>
      <p class="section-subheading">Barang yang baru dilaporkan atau berhasil diamankan petugas di posko kampus.</p>
    </div>

    <!-- Filter Switcher with Instant Micro-interaction -->
    <div class="discovery-filter-tabs">
      <button class="filter-tab active" data-filter="all">Semua (<?= count($recentReports) ?>)</button>
      <button class="filter-tab" data-filter="lost">🔴 Hilang</button>
      <button class="filter-tab" data-filter="found">🟢 Temuan</button>
      <a href="<?= url('/browse.php') ?>" class="filter-tab text-decoration-none" style="color: var(--tt-forest); font-weight: 700;">
        Semua &rarr;
      </a>
    </div>
  </div>

  <!-- Cards Grid -->
  <?php if (!empty($recentReports)): ?>
    <div class="discovery-grid" id="discovery-grid">
      <?php foreach ($recentReports as $rep): ?>
        <div class="discovery-card-item" data-type="<?= e($rep['report_type']) ?>">
          <div class="item-card">
            <div class="item-card-media">
              <img src="<?= asset($rep['primary_image']) ?>" alt="<?= e($rep['title']) ?>" class="item-card-img" loading="lazy">
              <div class="item-card-badges">
                <span class="badge-tag <?= $rep['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
                  <?= $rep['report_type'] === 'lost' ? 'HILANG' : 'DITEMUKAN' ?>
                </span>
                <span class="status-chip chip-<?= e($rep['status']) ?>">
                  <?= e(str_replace('_', ' ', $rep['status'])) ?>
                </span>
              </div>
            </div>

            <div class="item-card-content">
              <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
                <span class="badge bg-light text-muted border font-mono text-truncate" style="font-size: 0.68rem; max-width: 140px; padding: 0.2rem 0.5rem;">
                  <?= e($rep['category_name']) ?>
                </span>
                <span class="font-mono text-muted text-nowrap" style="font-size: 0.7rem;">
                  <?= format_date($rep['event_date']) ?>
                </span>
              </div>

              <h3 class="item-card-title">
                <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="text-decoration-none text-dark">
                  <?= e($rep['title']) ?>
                </a>
              </h3>

              <div class="d-flex align-items-center gap-1 text-muted mb-2" style="font-size: 0.8rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="text-muted flex-shrink-0"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span class="text-truncate"><?= e($rep['location_name']) ?></span>
              </div>

              <p class="item-card-desc">
                <?= e($rep['description']) ?>
              </p>

              <div class="item-card-meta">
                <span class="font-mono text-muted" style="font-size: 0.74rem;">#<?= e($rep['reference_code']) ?></span>
                <a href="<?= url('/item.php?id=' . $rep['id']) ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
                  Lihat Detail &rarr;
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-3">
      <a href="<?= url('/browse.php') ?>" class="btn-tactile btn-tactile-secondary px-4 py-2">
        Jelajahi Seluruh Katalog Barang (<?= $stats['total'] ?> Laporan) &rarr;
      </a>
    </div>
  <?php else: ?>
    <div class="surface-card p-5 text-center text-muted">
      <p class="mb-0">Belum ada laporan aktif saat ini.</p>
    </div>
  <?php endif; ?>
</section>

<!-- ============================================================================
     3-Step Trust Protocol (Bagaimana TitikTemu Bekerja)
     ============================================================================ -->
<section class="mb-5">
  <div class="text-center mb-4">
    <h2 class="section-heading">Protokol Rekonsiliasi Aman</h2>
    <p class="section-subheading mx-auto">
      Dirancang untuk melindungi privasi sivitas akademika dan mencegah klaim kepemilikan palsu.
    </p>
  </div>

  <div class="protocol-grid">
    <div class="protocol-card">
      <div class="protocol-step-num">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        01 / KUNCI CIRI RAHASIA
      </div>
      <h3 class="protocol-title">Proteksi Detail Khusus</h3>
      <p class="protocol-desc">
        Penemu barang mencatat detail unik (stiker tersembunyi, nomor seri, isi dompet) yang otomatis disembunyikan dari publik untuk mencegah klaim tanpa bukti.
      </p>
    </div>

    <div class="protocol-card">
      <div class="protocol-step-num">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
        02 / KLAIM &amp; VERIFIKASI
      </div>
      <h3 class="protocol-title">Validasi Identitas Sivitas</h3>
      <p class="protocol-desc">
        Pemilik asli mengajukan klaim dengan mendeskripsikan ciri khusus tersebut secara mandiri dan diverifikasi bersama kartu mahasiswa atau identitas resmi kampus.
      </p>
    </div>

    <div class="protocol-card">
      <div class="protocol-step-num">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        03 / SERAH TERIMA FISIK
      </div>
      <h3 class="protocol-title">Pengambilan di Posko Terpadu</h3>
      <p class="protocol-desc">
        Serah terima barang difasilitasi langsung di Posko Satpam Gedung Rektorat Lt. 1 dengan verifikasi berita acara digital untuk akuntabilitas penuh.
      </p>
    </div>
  </div>
</section>

<!-- ============================================================================
     Community Stream & Physical Security Hub
     ============================================================================ -->
<div class="row g-4 mb-4">
  <!-- Left: Real-time Activity Stream -->
  <div class="col-12 col-lg-7">
    <div class="surface-card h-100">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="text-primary"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          Aktivitas Terkini Sivitas
        </h2>
        <span class="status-chip chip-published font-mono" style="font-size: 0.68rem; padding: 0.15rem 0.5rem;">LIVE STREAM</span>
      </div>

      <div class="p-3">
        <?php if (!empty($recentActivities)): ?>
          <?php foreach ($recentActivities as $act): ?>
            <div class="activity-stream-item">
              <span class="activity-stream-dot"></span>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                  <a href="<?= url('/item.php?id=' . $act['report_id']) ?>" class="fw-bold text-dark text-decoration-none font-display" style="font-size: 0.88rem;">
                    <?= e($act['report_title']) ?>
                  </a>
                  <span class="status-chip chip-<?= e($act['new_status']) ?>" style="font-size: 0.68rem; padding: 0.15rem 0.5rem;">
                    <?= e(str_replace('_', ' ', $act['new_status'])) ?>
                  </span>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.76rem;">
                  <span class="font-mono">#<?= e($act['reference_code']) ?></span>
                  <span>&bull;</span>
                  <span class="font-mono"><?= format_datetime($act['created_at']) ?></span>
                </div>
                <?php if (!empty($act['note'])): ?>
                  <div class="text-muted small mt-1" style="font-size: 0.8rem;"><?= e($act['note']) ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="p-4 text-center text-muted small">
            Belum ada log aktivitas status yang tercatat.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right: Physical Campus Hub & Helpdesk -->
  <div class="col-12 col-lg-5">
    <div class="surface-card h-100" style="background: linear-gradient(180deg, #ffffff 0%, var(--tt-surface-muted) 100%);">
      <div class="surface-card-header">
        <h2 class="surface-card-title font-display">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="text-success"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          Posko Terpadu &amp; Layanan
        </h2>
        <span class="badge-tag badge-found">VERIFIKASI RESMI</span>
      </div>

      <div class="p-4">
        <h3 class="h6 fw-bold text-dark font-display mb-2">Lokasi Serah Terima Fisik:</h3>
        <p class="text-muted small mb-3">
          <strong>Ruang Pengamanan &amp; Satpam Terpadu</strong><br>
          Gedung Rektorat Lt. 1, Sayap Timur<br>
          Kampus Utama
        </p>

        <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom text-muted small">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          <span>Jam Layanan: <strong>Senin – Jumat, 07.30 – 17.00 WIB</strong></span>
        </div>

        <p class="text-muted small mb-3">
          Membawa kartu tanda mahasiswa (KTM) atau KTP asli saat proses verifikasi dan serah terima barang.
        </p>

        <div class="d-flex gap-2 flex-wrap">
          <a href="<?= url('/browse.php') ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm flex-grow-1 justify-content-center">
            Cari di Katalog
          </a>
          <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tactile btn-tactile-primary btn-tactile-sm flex-grow-1 justify-content-center">
            Buat Laporan Baru
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Snappy Client-Side Filter Switcher (Emil Kowalski Instant Filter Micro-Interaction) -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const tabs = document.querySelectorAll('.filter-tab[data-filter]');
  const items = document.querySelectorAll('.discovery-card-item');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const filter = tab.getAttribute('data-filter');

      // Update active tab state
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      // Filter cards with smooth opacity transition
      items.forEach(item => {
        const itemType = item.getAttribute('data-type');
        if (filter === 'all' || itemType === filter) {
          item.style.display = 'block';
          item.style.opacity = '0';
          item.style.transform = 'scale(0.98)';
          setTimeout(() => {
            item.style.transition = 'opacity 160ms cubic-bezier(0.23, 1, 0.32, 1), transform 160ms cubic-bezier(0.23, 1, 0.32, 1)';
            item.style.opacity = '1';
            item.style.transform = 'scale(1)';
          }, 10);
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
});
</script>
