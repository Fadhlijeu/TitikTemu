<!-- Hero Section (Editorial Asymmetric Layout) -->
<section class="hero-section reveal-fade-up is-visible">
  <div class="hero-grid">
    <div>
      <div class="hero-badge">
        <span class="hero-pulse-dot"></span>
        Sistem Terpusat Barang Hilang Kampus
      </div>

      <h1 class="font-display hero-title">
        Temukan yang Hilang.<br>
        <span class="hero-title-italic">Kembalikan yang Ditemukan.</span>
      </h1>

      <p class="hero-lead">
        TitikTemu mengorganisasi laporan barang tercecer di seluruh area kampus secara terstruktur, terdokumentasi, dan terverifikasi tanpa risiko tertimbun obrolan percakapan media sosial.
      </p>

      <!-- Search Hero Input -->
      <form action="<?= url('/browse.php') ?>" method="GET" class="hero-search-box">
        <input type="text" name="q" placeholder="Cari dompet, laptop, kunci, kartu identitas..." class="form-control hero-search-input" aria-label="Kata kunci pencarian">
        <button type="submit" class="btn btn-primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          Cari
        </button>
      </form>

      <!-- Quick Action Buttons -->
      <div class="hero-actions">
        <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-accent btn-lg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          Lapor Barang Hilang
        </a>
        <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-secondary btn-lg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
          Lapor Barang Temuan
        </a>
      </div>
    </div>

    <!-- Editorial Accent Box / Archive Visual -->
    <div class="archive-accent-box">
      <div class="archive-box-header">
        <span>CAMPUS ARCHIVE INDEX</span>
        <span>SEMESTER AKADEMIK 2026</span>
      </div>

      <div style="margin-bottom: 1.5rem;">
        <h3 class="font-display" style="font-size: 1.65rem; color: var(--tt-ink); margin-bottom: 0.5rem;">Prinsip Rekonsiliasi Terbuka</h3>
        <p style="font-size: 0.9rem; color: var(--tt-ink-light); line-height: 1.6;">
          Setiap laporan dipetakan dengan kode referensi unik, foto beresolusi jelas, lokasi gedung, serta catatan verifikasi kepemilikan ketat.
        </p>
      </div>

      <div class="archive-callout">
        <strong>Aturan Pengambilan:</strong> Penemu barang menyerahkan fisik barang ke pos keamanan kampus atau loker pusat arsip. Pemilik sah diverifikasi oleh Administrator melalui bukti fisik atau dokumen pendukung.
      </div>
    </div>
  </div>
</section>

<!-- Live Database Statistics Section -->
<section style="padding: 3rem 0; border-bottom: 1px solid var(--tt-border-subtle);" class="reveal-fade-up">
  <div style="margin-bottom: 1.5rem;">
    <h2 style="font-size: 0.84rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--tt-muted);">Statistik Data Riil Sistem</h2>
  </div>

  <div class="grid-stats">
    <div class="stat-box">
      <div class="stat-num"><?= $stats['total'] ?></div>
      <div class="stat-label">Total Laporan Terdata</div>
    </div>
    <div class="stat-box accent">
      <div class="stat-num"><?= $stats['lost'] ?></div>
      <div class="stat-label">Barang Dicari (Hilang)</div>
    </div>
    <div class="stat-box">
      <div class="stat-num"><?= $stats['found'] ?></div>
      <div class="stat-label">Barang Ditemukan</div>
    </div>
    <div class="stat-box">
      <div class="stat-num" style="color: var(--tt-forest);"><?= $stats['returned'] ?></div>
      <div class="stat-label">Berhasil Dikembalikan</div>
    </div>
  </div>
</section>

<!-- Recently Published Reports Section -->
<section style="padding: 3.5rem 0;" class="reveal-fade-up">
  <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
      <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700;">Arsip Terkini</span>
      <h2 class="font-display" style="font-size: clamp(1.8rem, 3vw, 2.3rem); color: var(--tt-ink);">Laporan Terbaru di Kampus</h2>
    </div>
    <a href="<?= url('/browse.php') ?>" class="btn btn-secondary btn-sm">Lihat Seluruh Katalog &rarr;</a>
  </div>

  <?php if (!empty($recentReports)): ?>
    <div class="grid-catalog">
      <?php foreach ($recentReports as $item): ?>
        <?php require dirname(__DIR__) . '/components/item-card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div style="text-align: center; padding: 3rem; background: var(--tt-surface); border: 1px dashed var(--tt-border); border-radius: var(--tt-radius-md);">
      <p style="color: var(--tt-muted);">Belum ada laporan barang yang diterbitkan.</p>
    </div>
  <?php endif; ?>
</section>

<!-- Categories Overview -->
<section style="padding: 3rem 0; border-top: 1px solid var(--tt-border-subtle);" class="reveal-fade-up">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700;">Klasifikasi Arsip</span>
    <h2 class="font-display" style="font-size: clamp(1.6rem, 2.5vw, 2rem); color: var(--tt-ink);">Kategori Barang Kampus</h2>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.25rem;">
    <?php foreach ($categories as $cat): ?>
      <a href="<?= url('/browse.php?category=' . $cat['id']) ?>" class="card interactive-hover" style="padding: 1.5rem 1.25rem; text-align: center; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 0.65rem;">
        <div style="width: 48px; height: 48px; border-radius: var(--tt-radius-md); background: var(--tt-forest-light); color: var(--tt-forest); display: flex; align-items: center; justify-content: center;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        </div>
        <div style="font-weight: 700; font-size: 0.94rem; color: var(--tt-ink);"><?= e($cat['name']) ?></div>
        <div style="font-size: 0.78rem; color: var(--tt-muted);"><?= e($cat['description'] ?? 'Katalog kategori') ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- How It Works Section -->
<section style="padding: 3.5rem 0; border-top: 1px solid var(--tt-border-subtle);" class="reveal-fade-up">
  <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem;">
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700;">Alur Operasional</span>
    <h2 class="font-display" style="font-size: clamp(1.8rem, 3vw, 2.2rem); color: var(--tt-ink);">Cara Kerja TitikTemu</h2>
    <p style="color: var(--tt-ink-light); font-size: 0.95rem;">
      Proses pelaporan dan klaim barang terstandarisasi untuk memastikan barang kembali tepat kepada pemilik sah.
    </p>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.75rem;">
    <div class="card interactive-hover" style="padding: 2rem;">
      <div style="font-family: var(--tt-font-mono); font-size: 1.5rem; font-weight: 800; color: var(--tt-forest); margin-bottom: 0.75rem;">01</div>
      <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Lapor dengan Rinci</h3>
      <p style="font-size: 0.88rem; color: var(--tt-ink-light); line-height: 1.6;">
        Buat laporan barang hilang atau temuan dengan mengisi kategori, lokasi gedung, tanggal kejadian, foto, serta ciri khusus rahasia.
      </p>
    </div>

    <div class="card interactive-hover" style="padding: 2rem;">
      <div style="font-family: var(--tt-font-mono); font-size: 1.5rem; font-weight: 800; color: var(--tt-forest); margin-bottom: 0.75rem;">02</div>
      <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Pencarian & Sinonim</h3>
      <p style="font-size: 0.88rem; color: var(--tt-ink-light); line-height: 1.6;">
        Cari barang menggunakan filter lokasi, warna, atau kata kunci. Kamus sinonim internal mempermudah pencocokan istilah pencarian.
      </p>
    </div>

    <div class="card interactive-hover" style="padding: 2rem;">
      <div style="font-family: var(--tt-font-mono); font-size: 1.5rem; font-weight: 800; color: var(--tt-forest); margin-bottom: 0.75rem;">03</div>
      <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Verifikasi Klaim</h3>
      <p style="font-size: 0.88rem; color: var(--tt-ink-light); line-height: 1.6;">
        Pemilik sah mengajukan klaim kepemilikan beserta bukti pendukung. Administrator memverifikasi sebelum barang diserahterimakan.
      </p>
    </div>
  </div>
</section>
