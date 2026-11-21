<div class="mb-3">
  <a href="<?= url('/browse.php') ?>" class="btn-tactile btn-tactile-secondary btn-tactile-sm">
    &larr; Kembali ke Katalog
  </a>
</div>

<div class="row g-4">
  <!-- Left Column: Gallery & Images -->
  <div class="col-12 col-lg-5">
    <div class="surface-card p-2 mb-3">
      <img src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" class="img-fluid rounded w-100" style="max-height: 380px; object-fit: cover;" id="main-item-img">
    </div>

    <?php if (!empty($report['images']) && count($report['images']) > 1): ?>
      <div class="d-flex gap-2 flex-wrap mb-4">
        <?php foreach ($report['images'] as $img): ?>
          <img src="<?= asset($img['image_path']) ?>" alt="Thumbnail" class="rounded border" style="width: 72px; height: 54px; object-fit: cover; cursor: pointer; transition: transform 0.15s ease;" onclick="document.getElementById('main-item-img').src=this.src;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Right Column: Specs & Claim Action -->
  <div class="col-12 col-lg-7">
    <div class="surface-card p-4 mb-4">
      <!-- Status Badges -->
      <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
        <span class="badge-tag <?= $report['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
          <?= strtoupper($report['report_type']) ?>
        </span>
        <span class="status-chip chip-<?= e($report['status']) ?>">
          <?= e(str_replace('_', ' ', $report['status'])) ?>
        </span>
        <span class="font-mono text-muted small ms-auto">#<?= e($report['reference_code']) ?></span>
      </div>

      <h1 class="h3 fw-bold text-dark font-display mb-2"><?= e($report['title']) ?></h1>
      <p class="text-muted small mb-4" style="line-height: 1.6; white-space: pre-line;">
        <?= e($report['description']) ?>
      </p>

      <!-- Claim Callout Action Box (When found item & open) -->
      <?php if ($report['report_type'] === 'found' && $report['status'] === 'published'): ?>
        <?php if ($userClaim): ?>
          <div class="surface-card p-3 mb-4" style="background: #eff6ff; border-color: #bfdbfe;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div>
                <strong class="text-primary font-display">Klaim Sedang Diproses:</strong>
                <p class="small text-muted mb-0">Anda telah mengajukan klaim untuk barang temuan ini. Petugas sedang memverifikasi.</p>
              </div>
              <a href="<?= url('/claims.php') ?>" class="btn-tactile btn-tactile-sm btn-tactile-secondary">
                Lihat Status Klaim &rarr;
              </a>
            </div>
          </div>
        <?php elseif (\App\Core\Auth::check()): ?>
          <div class="surface-card p-3 mb-4" style="background: #edf8f2; border-color: #bbf0d4;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
              <div>
                <h3 class="h6 fw-bold text-dark font-display mb-1">Merasa Memiliki Barang Temuan Ini?</h3>
                <p class="text-muted small mb-0">Ajukan bukti kepemilikan dan deskripsikan ciri khusus untuk diverifikasi admin.</p>
              </div>
              <a href="<?= url('/claim-create.php?report_id=' . $report['id']) ?>" class="btn-tactile btn-tactile-primary">
                Ajukan Klaim Kepemilikan &rarr;
              </a>
            </div>
          </div>
        <?php else: ?>
          <div class="surface-card p-3 mb-4" style="background: var(--tt-surface-muted);">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
              <div>
                <h3 class="h6 fw-bold text-dark font-display mb-1">Merasa Memiliki Barang Temuan Ini?</h3>
                <p class="text-muted small mb-0">Masuk ke akun mahasiswa terlebih dahulu untuk mengajukan klaim resmi.</p>
              </div>
              <a href="<?= url('/login.php') ?>" class="btn-tactile btn-tactile-secondary">
                Masuk untuk Klaim &rarr;
              </a>
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <!-- Specs Table -->
      <div class="surface-card overflow-hidden mb-4">
        <table class="table-modern">
          <tbody>
            <tr>
              <th style="width: 32%;">Kategori</th>
              <td class="fw-semibold text-dark font-display"><?= e($report['category_name']) ?></td>
            </tr>
            <tr>
              <th>Lokasi Kejadian</th>
              <td><?= e($report['location_name']) ?> <span class="text-muted">(<?= e($report['location_building']) ?>)</span></td>
            </tr>
            <tr>
              <th>Tanggal Kejadian</th>
              <td class="font-mono"><?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></td>
            </tr>
            <tr>
              <th>Warna / Merek</th>
              <td><?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></td>
            </tr>
            <tr>
              <th>Pelapor</th>
              <td><?= e($report['author_name']) ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Secret Details (Visible to Author or Admin Only) -->
      <?php if (!empty($report['private_details'])): ?>
        <div class="secret-box-modern">
          <div class="secret-box-header">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <span>Ciri Khusus Rahasia (Hanya Anda & Admin):</span>
          </div>
          <div class="secret-box-body">
            <?= e($report['private_details']) ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
