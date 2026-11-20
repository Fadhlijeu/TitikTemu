<div style="max-width: 980px; margin: 0 auto;">
  <!-- Breadcrumb & Navigation -->
  <div style="margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--color-muted); display: flex; align-items: center; gap: 0.5rem;">
    <a href="<?= url('/browse.php') ?>">&larr; Kembali ke Katalog</a>
    <span>/</span>
    <span><?= e($report['category_name']) ?></span>
    <span>/</span>
    <span style="font-family: var(--font-mono); font-weight: 600;">#<?= e($report['reference_code']) ?></span>
  </div>

  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; margin-bottom: 3rem;">
    <!-- Left Column: Gallery -->
    <div>
      <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); overflow: hidden; margin-bottom: 1rem;">
        <img id="main-image" src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" style="width: 100%; aspect-ratio: 4/3; object-fit: cover;">
      </div>

      <?php if (!empty($report['images']) && count($report['images']) > 1): ?>
        <div style="display: flex; gap: 0.5rem; overflow-x: auto; padding-bottom: 0.5rem;">
          <?php foreach ($report['images'] as $img): ?>
            <img src="<?= asset($img['image_path']) ?>" alt="Thumbnail" onclick="document.getElementById('main-image').src = this.src" style="width: 72px; height: 54px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border); cursor: pointer;">
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right Column: Details & Claim CTA -->
    <div>
      <div style="display: flex; gap: 0.5rem; align-items: center; margin-bottom: 0.75rem;">
        <span class="badge-type-<?= $report['report_type'] ?>" style="font-size: 0.8rem; padding: 0.2rem 0.6rem;">
          <?= $report['report_type'] === 'lost' ? 'BARANG HILANG' : 'BARANG DITEMUKAN' ?>
        </span>
        <?= status_badge($report['status']) ?>
      </div>

      <h1 class="font-display" style="font-size: 2.2rem; line-height: 1.2; color: var(--color-ink); margin-bottom: 1rem;">
        <?= e($report['title']) ?>
      </h1>

      <div style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1.5rem;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.88rem;">
          <div>
            <span style="color: var(--color-muted); display: block; font-size: 0.78rem; text-transform: uppercase;">Kategori</span>
            <strong><?= e($report['category_name']) ?></strong>
          </div>
          <div>
            <span style="color: var(--color-muted); display: block; font-size: 0.78rem; text-transform: uppercase;">Lokasi</span>
            <strong><?= e($report['location_name']) ?></strong>
          </div>
          <div>
            <span style="color: var(--color-muted); display: block; font-size: 0.78rem; text-transform: uppercase;">Tanggal Kejadian</span>
            <strong><?= format_date($report['event_date']) ?></strong>
          </div>
          <div>
            <span style="color: var(--color-muted); display: block; font-size: 0.78rem; text-transform: uppercase;">Warna / Merek</span>
            <strong><?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></strong>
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
          <div style="background: var(--color-surface); border: 2px solid var(--color-forest); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1.5rem;">
            <h4 style="font-size: 1.05rem; margin-bottom: 0.35rem; color: var(--color-forest);">Apakah ini barang milik Anda?</h4>
            <p style="font-size: 0.85rem; color: var(--color-ink-light); margin-bottom: 1rem;">
              Ajukan klaim kepemilikan dengan menyertakan bukti fisik, ciri khusus, atau dokumen pendukung.
            </p>
            <a href="<?= url('/claim-create.php?report_id=' . $report['id']) ?>" class="btn btn-primary" style="width: 100%;">
              Ajukan Klaim Kepemilikan Barang Ini &rarr;
            </a>
          </div>
        <?php endif; ?>
      <?php elseif ($report['report_type'] === 'found' && !Auth::check()): ?>
        <div class="card" style="padding: 1rem 1.25rem; margin-bottom: 1.5rem; background: #fdfbf7;">
          <p style="font-size: 0.88rem; margin-bottom: 0.5rem; color: var(--color-ink);">
            Merasa memiliki barang ini? Silakan masuk terlebih dahulu untuk mengajukan klaim.
          </p>
          <a href="<?= url('/login.php') ?>" class="btn btn-secondary btn-sm">Masuk untuk Mengajukan Klaim</a>
        </div>
      <?php endif; ?>

      <!-- Description -->
      <div style="margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.05rem; margin-bottom: 0.5rem;">Deskripsi Lengkap</h3>
        <p style="font-size: 0.95rem; color: var(--color-ink-light); line-height: 1.7; white-space: pre-line;">
          <?= e($report['description']) ?>
        </p>
      </div>

      <!-- Author / Private Details (Only visible to owner or admin) -->
      <?php if (!empty($report['private_details'])): ?>
        <div style="background: #fff8e1; border: 1px solid #ffe082; border-radius: var(--radius-sm); padding: 1rem; margin-bottom: 1.5rem;">
          <div style="font-size: 0.78rem; text-transform: uppercase; font-weight: 700; color: #b78103; margin-bottom: 0.25rem;">
            Catatan Rahasia / Ciri Khusus (Hanya Terlihat Oleh Pelapor & Admin)
          </div>
          <div style="font-size: 0.88rem; color: #5d4037;">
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
          <div style="display: flex; gap: 1rem; align-items: flex-start; padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border-subtle);">
            <div style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--color-muted); min-width: 130px;">
              <?= format_datetime($hist['created_at']) ?>
            </div>
            <div>
              <div style="font-size: 0.88rem; font-weight: 700; color: var(--color-ink);">
                Status: <?= e($hist['old_status']) ?> &rarr; <?= e($hist['new_status']) ?>
              </div>
              <div style="font-size: 0.85rem; color: var(--color-ink-light); margin-top: 0.2rem;">
                <?= e($hist['note'] ?? 'Pembaruan status operasional') ?> &bull; <span style="color: var(--color-muted);">oleh <?= e($hist['actor_name']) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
