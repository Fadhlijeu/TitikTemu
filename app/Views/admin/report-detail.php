<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--tt-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('/admin/reports.php') ?>" style="color: var(--tt-forest); text-decoration: none; font-weight: 600;">&larr; Kembali ke Daftar Seluruh Laporan</a>
  </div>
  <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Moderasi & Manajemen Status</span>
  <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Laporan #<?= e($report['reference_code']) ?>: <?= e($report['title']) ?></h1>
</div>

<div class="report-detail-admin-grid">
  <!-- Left Column: Report Details & Private Details -->
  <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 1.75rem);">
    <div style="display: flex; gap: 0.5rem; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap;">
      <span class="badge-type-<?= $report['report_type'] ?>"><?= strtoupper($report['report_type']) ?></span>
      <?= status_badge($report['status']) ?>
    </div>

    <div style="margin-bottom: 1.5rem;">
      <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--tt-ink);"><?= e($report['title']) ?></h3>
      <p style="font-size: 0.94rem; color: var(--tt-ink-light); line-height: 1.6; white-space: pre-line;">
        <?= e($report['description']) ?>
      </p>
    </div>

    <div style="background: var(--tt-bg); border-radius: var(--tt-radius-sm); padding: 1.15rem; margin-bottom: 1.5rem; font-size: 0.88rem; border: 1px solid var(--tt-border-subtle);">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem;">
        <div><strong style="color: var(--tt-ink);">Kategori:</strong> <?= e($report['category_name']) ?></div>
        <div><strong style="color: var(--tt-ink);">Lokasi:</strong> <?= e($report['location_name']) ?> (<?= e($report['location_building']) ?>)</div>
        <div><strong style="color: var(--tt-ink);">Tanggal:</strong> <?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></div>
        <div><strong style="color: var(--tt-ink);">Warna / Merek:</strong> <?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></div>
        <div><strong style="color: var(--tt-ink);">Pelapor:</strong> <?= e($report['author_name']) ?></div>
        <div><strong style="color: var(--tt-ink);">Email Kontak:</strong> <?= e($report['author_email']) ?></div>
      </div>
    </div>

    <!-- Private Characteristics -->
    <div class="secret-details-box">
      <div style="font-weight: 700; font-size: 0.8rem; text-transform: uppercase; color: #925c04; margin-bottom: 0.35rem; letter-spacing: 0.05em;">
        Ciri Khusus Rahasia dari Pelapor:
      </div>
      <div style="font-size: 0.9rem; color: #633f00; line-height: 1.5;">
        <?= e($report['private_details'] ?: 'Pelapor tidak menyertakan ciri rahasia khusus.') ?>
      </div>
    </div>

    <!-- Images -->
    <?php if (!empty($report['images'])): ?>
      <div>
        <h4 style="font-size: 0.95rem; margin-bottom: 0.5rem; color: var(--tt-ink);">Foto Bukti Lampiran:</h4>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <?php foreach ($report['images'] as $img): ?>
            <a href="<?= asset($img['image_path']) ?>" target="_blank" style="display: inline-block;">
              <img src="<?= asset($img['image_path']) ?>" alt="Bukti" style="width: 100px; height: 75px; object-fit: cover; border-radius: var(--tt-radius-sm); border: 1px solid var(--tt-border);">
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Right Column: Status Change & Action Box -->
  <div>
    <div class="card reveal-fade-up" style="padding: clamp(1.25rem, 3vw, 1.75rem); margin-bottom: 1.75rem; position: sticky; top: calc(var(--tt-header-height) + 1.5rem);">
      <h3 style="font-size: 1.15rem; margin-bottom: 1rem; color: var(--tt-ink);">Perbarui Status Operasional</h3>

      <form action="<?= url('/admin/report-status.php') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $report['id'] ?>">

        <div class="form-group">
          <label class="form-label" for="mod-status">Status Baru</label>
          <select id="mod-status" name="status" class="form-control" required>
            <option value="published" <?= $report['status'] === 'published' ? 'selected' : '' ?>>published (Terbit di Katalog)</option>
            <option value="pending_review" <?= $report['status'] === 'pending_review' ? 'selected' : '' ?>>pending_review (Perlu Moderasi)</option>
            <option value="claim_pending" <?= $report['status'] === 'claim_pending' ? 'selected' : '' ?>>claim_pending (Sedang Dalam Klaim)</option>
            <option value="returned" <?= $report['status'] === 'returned' ? 'selected' : '' ?>>returned (Sudah Dikembalikan)</option>
            <option value="resolved" <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>resolved (Selesai)</option>
            <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : '' ?>>rejected (Ditolak / Laporan Palsu)</option>
            <option value="archived" <?= $report['status'] === 'archived' ? 'selected' : '' ?>>archived (Diarsipkan)</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="mod-note">Catatan Pembaruan (Disimpan ke Log Audit)</label>
          <textarea id="mod-note" name="note" class="form-control" placeholder="Tuliskan alasan perubahan status operasional..." required style="min-height: 80px;"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Terapkan Perubahan Status</button>
      </form>
    </div>

    <!-- Connected Claims -->
    <div class="card reveal-fade-up" style="padding: 1.5rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 1rem; color: var(--tt-ink);">Klaim Terkait Barang Ini (<?= count($claims) ?>)</h3>
      <?php if (!empty($claims)): ?>
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; padding: 0;">
          <?php foreach ($claims as $c): ?>
            <li style="padding: 0.85rem 1rem; background: var(--tt-bg); border-radius: var(--tt-radius-sm); display: flex; justify-content: space-between; align-items: center; border: 1px solid var(--tt-border-subtle); flex-wrap: wrap; gap: 0.5rem;">
              <div>
                <strong style="color: var(--tt-ink);"><?= e($c['claimant_name']) ?></strong>
                <div style="font-size: 0.78rem; color: var(--tt-muted);"><?= format_datetime($c['created_at']) ?></div>
              </div>
              <div style="display: flex; gap: 0.5rem; align-items: center;">
                <?= status_badge($c['status']) ?>
                <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn btn-secondary btn-sm">Tinjau</a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p style="font-size: 0.88rem; color: var(--tt-muted); margin: 0;">Belum ada pengajuan klaim untuk barang ini.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
