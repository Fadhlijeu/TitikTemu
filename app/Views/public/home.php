<!-- Hero Section (Editorial Asymmetric Layout) -->
<section style="padding: 3rem 0 4rem; border-bottom: 1px solid var(--color-border-subtle);">
  <div style="display: grid; grid-template-columns: 1.25fr 0.95fr; gap: 3rem; align-items: center;">
    <div>
      <div style="display: inline-flex; align-items: center; gap: 0.5rem; background-color: var(--color-surface); border: 1px solid var(--color-border); padding: 0.3rem 0.8rem; border-radius: var(--radius-sm); font-size: 0.82rem; font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-forest); margin-bottom: 1.25rem;">
        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background-color: #2e7d32;"></span>
        Sistem Terpusat Barang Hilang Kampus
      </div>

      <h1 class="font-display" style="font-size: clamp(2.5rem, 4.5vw, 4rem); line-height: 1.1; margin-bottom: 1.25rem; color: var(--color-ink);">
        Temukan yang Hilang.<br>
        <span style="font-style: italic; color: var(--color-forest);">Kembalikan yang Ditemukan.</span>
      </h1>

      <p style="font-size: 1.12rem; color: var(--color-ink-light); max-width: 540px; margin-bottom: 2rem; line-height: 1.6;">
        TitikTemu mengorganisasi laporan barang tercecer di seluruh area kampus secara terstruktur, terdokumentasi, dan terverifikasi tanpa risiko tertimbun obrolan grup percakapan.
      </p>

      <!-- Search Hero Input -->
      <form action="<?= url('/browse.php') ?>" method="GET" style="display: flex; gap: 0.5rem; max-width: 520px; margin-bottom: 1.75rem; background: var(--color-surface); padding: 0.4rem; border-radius: var(--radius-md); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
        <input type="text" name="q" placeholder="Cari dompet, laptop, kunci, kartu identitas..." class="form-control" style="border: none; background: transparent; box-shadow: none; font-size: 0.95rem;">
        <button type="submit" class="btn btn-primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          Cari
        </button>
      </form>

      <!-- Quick Action Buttons -->
      <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-accent">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          Lapor Barang Hilang
        </a>
        <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-secondary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
          Lapor Barang Temuan
        </a>
      </div>
    </div>

    <!-- Editorial Accent Box / Archive Visual -->
    <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-md); position: relative;">
      <div style="font-family: var(--font-mono); font-size: 0.75rem; text-transform: uppercase; color: var(--color-muted); margin-bottom: 1rem; border-bottom: 1px solid var(--color-border-subtle); padding-bottom: 0.5rem; display: flex; justify-content: space-between;">
        <span>CAMPUS ARCHIVE INDEX</span>
        <span>ACADEMIC YEAR 2026</span>
      </div>

      <div style="margin-bottom: 1.5rem;">
        <h3 class="font-display" style="font-size: 1.6rem; color: var(--color-ink); margin-bottom: 0.5rem;">Prinsip Rekonsiliasi Terbuka</h3>
        <p style="font-size: 0.88rem; color: var(--color-ink-light); line-height: 1.6;">
          Setiap laporan dipetakan dengan kode referensi unik, foto resolusi jelas, lokasi koordinat gedung, dan catatan verifikasi kepemilikan ketat.
        </p>
      </div>

      <div style="background-color: var(--color-paper); border-left: 3px solid var(--color-forest); padding: 1rem; border-radius: var(--radius-sm); font-size: 0.85rem; color: var(--color-ink-light);">
        <strong>Aturan Pengambilan:</strong> Penemu barang menyerahkan fisik barang ke pos keamanan atau loker pusat arsip. Pemilik sah diverifikasi oleh Administrator melalui bukti fisik atau dokumen pendukung.
      </div>
    </div>
  </div>
</section>

<!-- Live Database Statistics Section -->
<section style="padding: 3rem 0; border-bottom: 1px solid var(--color-border-subtle);">
  <div style="margin-bottom: 1.5rem;">
    <h2 style="font-size: 1.25rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-muted); font-size: 0.88rem;">Statistik Data Riil Sistem</h2>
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
      <div class="stat-num" style="color: var(--color-forest);"><?= $stats['returned'] ?></div>
      <div class="stat-label">Berhasil Dikembalikan</div>
    </div>
  </div>
</section>

<!-- Recently Published Reports Section -->
<section style="padding: 3.5rem 0;">
  <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
    <div>
      <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Arsip Terkini</span>
      <h2 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Laporan Terbaru di Kampus</h2>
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
    <div style="text-align: center; padding: 3rem; background: var(--color-surface); border: 1px dashed var(--color-border); border-radius: var(--radius-md);">
      <p style="color: var(--color-muted);">Belum ada laporan barang yang diterbitkan.</p>
    </div>
  <?php endif; ?>
</section>

<!-- Categories Overview -->
<section style="padding: 3rem 0; border-top: 1px solid var(--color-border-subtle);">
  <div style="margin-bottom: 2rem;">
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Klasifikasi Arsip</span>
    <h2 class="font-display" style="font-size: 2rem; color: var(--color-ink);">Kategori Barang Kampus</h2>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
    <?php foreach ($categories as $cat): ?>
      <a href="<?= url('/browse.php?category=' . $cat['id']) ?>" class="card" style="padding: 1.25rem; text-align: center; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
        <div style="width: 44px; height: 44px; border-radius: var(--radius-md); background: var(--color-forest-light); color: var(--color-forest); display: flex; align-items: center; justify-content: center;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        </div>
        <div style="font-weight: 700; font-size: 0.92rem; color: var(--color-ink);"><?= e($cat['name']) ?></div>
        <div style="font-size: 0.78rem; color: var(--color-muted);"><?= e($cat['description'] ?? 'Katalog kategori') ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- How It Works Section -->
<section style="padding: 3.5rem 0; border-top: 1px solid var(--color-border-subtle);">
  <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem;">
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Alur Operasional</span>
    <h2 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Cara Kerja TitikTemu</h2>
    <p style="color: var(--color-ink-light); font-size: 0.95rem;">
      Proses pelaporan dan klaim barang terstandarisasi untuk memastikan barang kembali tepat kepada pemilik sah.
    </p>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem;">
    <div class="card" style="padding: 2rem;">
      <div style="font-family: var(--font-mono); font-size: 1.5rem; font-weight: 800; color: var(--color-forest); margin-bottom: 0.75rem;">01</div>
      <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Lapor dengan Rinci</h3>
      <p style="font-size: 0.88rem; color: var(--color-ink-light); line-height: 1.6;">
        Buat laporan barang hilang atau temuan dengan mengisi kategori, lokasi gedung, tanggal kejadian, foto, serta ciri khusus rahasia.
      </p>
    </div>

    <div class="card" style="padding: 2rem;">
      <div style="font-family: var(--font-mono); font-size: 1.5rem; font-weight: 800; color: var(--color-forest); margin-bottom: 0.75rem;">02</div>
      <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Pencarian & Sinonim</h3>
      <p style="font-size: 0.88rem; color: var(--color-ink-light); line-height: 1.6;">
        Cari barang menggunakan filter lokasi, warna, atau kata kunci. Kamus sinonim internal mempermudah pencocokan istilah pencarian.
      </p>
    </div>

    <div class="card" style="padding: 2rem;">
      <div style="font-family: var(--font-mono); font-size: 1.5rem; font-weight: 800; color: var(--color-forest); margin-bottom: 0.75rem;">03</div>
      <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Verifikasi Klaim</h3>
      <p style="font-size: 0.88rem; color: var(--color-ink-light); line-height: 1.6;">
        Pemilik sah mengajukan klaim kepemilikan beserta bukti pendukung. Administrator memverifikasi sebelum barang diserahterimakan.
      </p>
    </div>
  </div>
</section>
