<div style="max-width: 1040px; margin: 0 auto;">
  <!-- Breadcrumb & Navigation -->
  <div style="margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--tt-muted); display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
    <a href="<?= url('/browse.php') ?>">&larr; Kembali ke Katalog</a>
    <span>/</span>
    <span><?= e($report['category_name']) ?></span>
    <span>/</span>
    <span style="font-family: var(--tt-font-mono); font-weight: 600;">#<?= e($report['reference_code']) ?></span>
  </div>

  <div class="item-detail-grid">
    <!-- Left Column: Gallery -->
    <div>
      <div class="item-gallery-primary">
        <img id="main-image" src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" class="item-gallery-img">
      </div>

      <?php if (!empty($report['images']) && count($report['images']) > 1): ?>
        <div class="item-thumbnails">
          <?php foreach ($report['images'] as $idx => $img): ?>
            <img src="<?= asset($img['image_path']) ?>" alt="Thumbnail <?= $idx + 1 ?>" class="item-thumb <?= $idx === 0 ? 'active' : '' ?>" onclick="document.getElementById('main-image').src = this.src; document.querySelectorAll('.item-thumb').forEach(t => t.classList.remove('active')); this.classList.add('active');">
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right Column: Details & Claim CTA -->
    <div>
      <div style="display: flex; gap: 0.5rem; align-items: center; margin-bottom: 0.85rem;">
        <span class="badge-type-<?= $report['report_type'] ?>">
          <?= $report['report_type'] === 'lost' ? 'BARANG HILANG' : 'BARANG DITEMUKAN' ?>
        </span>
        <?= status_badge($report['status']) ?>
      </div>

      <h1 class="font-display" style="font-size: clamp(1.8rem, 3vw, 2.35rem); line-height: 1.2; color: var(--tt-ink); margin-bottom: 1.25rem;">
        <?= e($report['title']) ?>
      </h1>

      <div class="card" style="padding: 1.35rem; margin-bottom: 1.5rem; background-color: var(--tt-surface);">
        <div class="specs-grid">
          <div>
            <span style="color: var(--tt-muted); display: block; font-size: 0.76rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Kategori</span>
            <strong style="color: var(--tt-ink); font-size: 0.95rem;"><?= e($report['category_name']) ?></strong>
          </div>
          <div>
            <span style="color: var(--tt-muted); display: block; font-size: 0.76rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Lokasi Kampus</span>
            <strong style="color: var(--tt-ink); font-size: 0.95rem;"><?= e($report['location_name']) ?></strong>
          </div>
          <div>
            <span style="color: var(--tt-muted); display: block; font-size: 0.76rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Tanggal Kejadian</span>
            <strong style="color: var(--tt-ink); font-size: 0.95rem;"><?= format_date($report['event_date']) ?></strong>
          </div>
          <div>
            <span style="color: var(--tt-muted); display: block; font-size: 0.76rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Warna / Merek</span>
            <strong style="color: var(--tt-ink); font-size: 0.95rem;"><?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></strong>
          </div>
        </div>
      </div>

      <!-- Claim CTA Action Area -->
      <?php if ($canClaim): ?>
        <?php if ($hasClaimed): ?>
          <div class="alert alert-info" style="margin-bottom: 1.5rem;">
            Anda telah mengajukan klaim untuk barang ini. Status klaim dapat dipantau melalui menu <a href="<?= url('/claims.php') ?>"><strong>Klaim Saya</strong></a>.
          </div>
        <?php else: ?>
          <div class="card" style="border: 2px solid var(--tt-forest); padding: 1.5rem; margin-bottom: 1.75rem; background: var(--tt-surface);">
            <h4 style="font-size: 1.1rem; margin-bottom: 0.35rem; color: var(--tt-forest);">Apakah ini barang milik Anda?</h4>
            <p style="font-size: 0.88rem; color: var(--tt-ink-light); margin-bottom: 1.25rem; line-height: 1.5;">
              Ajukan klaim kepemilikan dengan menyertakan bukti fisik, ciri khusus, atau dokumen pendukung.
            </p>
            <a href="<?= url('/claim-create.php?report_id=' . $report['id']) ?>" class="btn btn-primary btn-block">
              Ajukan Klaim Kepemilikan Barang Ini &rarr;
            </a>
          </div>
        <?php endif; ?>
      <?php elseif ($report['report_type'] === 'found' && !\App\Core\Auth::check()): ?>
        <div class="card" style="padding: 1.25rem; margin-bottom: 1.5rem; background: var(--tt-surface);">
          <p style="font-size: 0.9rem; margin-bottom: 0.75rem; color: var(--tt-ink);">
            Merasa memiliki barang ini? Silakan masuk terlebih dahulu untuk mengajukan klaim.
          </p>
          <a href="<?= url('/login.php') ?>" class="btn btn-secondary btn-sm">Masuk untuk Mengajukan Klaim</a>
        </div>
      <?php endif; ?>

      <!-- Description -->
      <div style="margin-bottom: 1.75rem;">
        <h3 style="font-size: 1.1rem; margin-bottom: 0.65rem;">Deskripsi Lengkap</h3>
        <p style="font-size: 0.95rem; color: var(--tt-ink-light); line-height: 1.7; white-space: pre-line;">
          <?= e($report['description']) ?>
        </p>
      </div>

      <!-- Author / Private Details (Only visible to owner or admin) -->
      <?php if (!empty($report['private_details'])): ?>
        <div style="background: #fff8e1; border: 1px solid #ffe082; border-radius: var(--tt-radius-sm); padding: 1.15rem; margin-bottom: 1.5rem;">
          <div style="font-size: 0.78rem; text-transform: uppercase; font-weight: 700; color: #b78103; margin-bottom: 0.35rem;">
            Catatan Rahasia / Ciri Khusus (Hanya Terlihat Oleh Pelapor & Admin)
          </div>
          <div style="font-size: 0.9rem; color: #5d4037; line-height: 1.55;">
            <?= e($report['private_details']) ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Status Transition Timeline -->
  <?php if (!empty($statusHistories)): ?>
    <section class="card" style="padding: 1.75rem; margin-bottom: 3rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 1.25rem;">Riwayat Penanganan Barang</h3>
      <div style="display: flex; flex-direction: column; gap: 1rem;">
        <?php foreach ($statusHistories as $hist): ?>
          <div style="display: flex; gap: 1rem; align-items: flex-start; padding-bottom: 0.75rem; border-bottom: 1px solid var(--tt-border-subtle); flex-wrap: wrap;">
            <div style="font-family: var(--tt-font-mono); font-size: 0.78rem; color: var(--tt-muted); min-width: 140px;">
              <?= format_datetime($hist['created_at']) ?>
            </div>
            <div style="flex: 1;">
              <div style="font-size: 0.9rem; font-weight: 700; color: var(--tt-ink);">
                Status: <?= e($hist['old_status']) ?> &rarr; <?= e($hist['new_status']) ?>
              </div>
              <div style="font-size: 0.85rem; color: var(--tt-ink-light); margin-top: 0.2rem;">
                <?= e($hist['note'] ?? 'Pembaruan status operasional') ?> &bull; <span style="color: var(--tt-muted);">oleh <?= e($hist['actor_name']) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
