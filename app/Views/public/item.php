<div class="mb-3">
  <a href="<?= url('/browse.php') ?>" class="text-decoration-none text-secondary small">&larr; Kembali ke Katalog Barang</a>
</div>

<div class="row g-4">
  <!-- Left Column: Images -->
  <div class="col-12 col-lg-5">
    <div class="card mb-3">
      <div class="card-body p-2">
        <img src="<?= asset($report['primary_image']) ?>" alt="<?= e($report['title']) ?>" class="img-fluid rounded border w-100" style="max-height: 380px; object-fit: cover;" id="main-item-img">
      </div>
    </div>

    <?php if (!empty($report['images']) && count($report['images']) > 1): ?>
      <div class="d-flex gap-2 flex-wrap">
        <?php foreach ($report['images'] as $img): ?>
          <img src="<?= asset($img['image_path']) ?>" alt="Thumbnail" class="rounded border" style="width: 72px; height: 54px; object-fit: cover; cursor: pointer;" onclick="document.getElementById('main-item-img').src=this.src;">
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Right Column: Specs & Actions -->
  <div class="col-12 col-lg-7">
    <div class="card mb-4">
      <div class="card-body p-4">
        <!-- Badges -->
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge <?= $report['report_type'] === 'lost' ? 'badge-lost' : 'badge-found' ?>">
            <?= strtoupper($report['report_type']) ?>
          </span>
          <?= status_badge($report['status']) ?>
          <span class="font-monospace text-secondary small ms-auto">#<?= e($report['reference_code']) ?></span>
        </div>

        <h1 class="h4 fw-bold text-dark mb-3"><?= e($report['title']) ?></h1>

        <!-- Primary Claim Callout (When found item & open) -->
        <?php if ($report['report_type'] === 'found' && $report['status'] === 'published'): ?>
          <?php if ($userClaim): ?>
            <div class="alert alert-info d-flex align-items-center justify-content-between mb-4">
              <div>
                <strong>Klaim Diajukan:</strong> Anda telah mengajukan klaim untuk barang ini.
              </div>
              <a href="<?= url('/claims.php') ?>" class="btn btn-sm btn-outline-info">Pantau Klaim</a>
            </div>
          <?php elseif (\App\Core\Auth::check()): ?>
            <div class="card border-primary bg-primary bg-opacity-10 mb-4">
              <div class="card-body p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <div>
                  <h6 class="fw-bold text-primary mb-1">Merasa Memiliki Barang Ini?</h6>
                  <p class="text-secondary small mb-0">Ajukan verifikasi bukti kepemilikan kepada pihak administrator kampus.</p>
                </div>
                <a href="<?= url('/claim-create.php?report_id=' . $report['id']) ?>" class="btn btn-primary btn-sm text-nowrap fw-semibold px-3">
                  Ajukan Klaim &rarr;
                </a>
              </div>
            </div>
          <?php else: ?>
            <div class="card border-secondary bg-light mb-4">
              <div class="card-body p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <div>
                  <h6 class="fw-bold text-dark mb-1">Merasa Memiliki Barang Ini?</h6>
                  <p class="text-secondary small mb-0">Masuk terlebih dahulu ke akun mahasiswa untuk mengajukan klaim.</p>
                </div>
                <a href="<?= url('/login.php') ?>" class="btn btn-outline-primary btn-sm text-nowrap fw-semibold px-3">
                  Masuk untuk Klaim
                </a>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>

        <!-- Specs Table -->
        <div class="table-responsive mb-4">
          <table class="table table-bordered table-sm small mb-0">
            <tbody>
              <tr>
                <th class="bg-light text-secondary" style="width: 30%;">Kategori</th>
                <td class="fw-semibold text-dark"><?= e($report['category_name']) ?></td>
              </tr>
              <tr>
                <th class="bg-light text-secondary">Lokasi Kejadian</th>
                <td><?= e($report['location_name']) ?> <span class="text-secondary">(<?= e($report['location_building']) ?>)</span></td>
              </tr>
              <tr>
                <th class="bg-light text-secondary">Tanggal & Waktu</th>
                <td><?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></td>
              </tr>
              <tr>
                <th class="bg-light text-secondary">Merek / Brand</th>
                <td><?= e($report['brand'] ?: '-') ?></td>
              </tr>
              <tr>
                <th class="bg-light text-secondary">Warna Utama</th>
                <td><?= e($report['color'] ?: '-') ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Description -->
        <h6 class="fw-bold mb-2">Deskripsi Lengkap</h6>
        <p class="text-secondary small mb-0" style="line-height: 1.6; white-space: pre-line;">
          <?= e($report['description']) ?>
        </p>

        <!-- Private Details (Owner or Admin only) -->
        <?php if (!empty($report['private_details'])): ?>
          <div class="secret-details-box mt-4">
            <h6 class="fw-bold text-warning mb-1" style="color: #925c04 !important;">Ciri Khusus Rahasia (Internal):</h6>
            <div class="small" style="color: #633f00;"><?= e($report['private_details']) ?></div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
