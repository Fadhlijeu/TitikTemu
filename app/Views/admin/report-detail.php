<div style="margin-bottom: 2rem;">
  <div style="font-size: 0.85rem; color: var(--color-muted); margin-bottom: 0.5rem;">
    <a href="<?= url('/admin/reports.php') ?>">&larr; Kembali ke Daftar Seluruh Laporan</a>
  </div>
  <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Moderasi & Manajemen Status</span>
  <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Laporan #<?= e($report['reference_code']) ?>: <?= e($report['title']) ?></h1>
</div>

<div style="display: grid; grid-template-columns: 1.25fr 0.95fr; gap: 2rem; margin-bottom: 2rem;">
  <!-- Left Column: Report Details & Private Details -->
  <div class="card" style="padding: 1.75rem;">
    <div style="display: flex; gap: 0.5rem; align-items: center; margin-bottom: 1.25rem;">
      <span class="badge-type-<?= $report['report_type'] ?>"><?= strtoupper($report['report_type']) ?></span>
      <?= status_badge($report['status']) ?>
    </div>

    <div style="margin-bottom: 1.5rem;">
      <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;"><?= e($report['title']) ?></h3>
      <p style="font-size: 0.92rem; color: var(--color-ink-light); line-height: 1.6; white-space: pre-line;">
        <?= e($report['description']) ?>
      </p>
    </div>

    <div style="background: var(--color-paper); border-radius: var(--radius-sm); padding: 1rem; margin-bottom: 1.5rem; font-size: 0.88rem;">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
        <div><strong>Kategori:</strong> <?= e($report['category_name']) ?></div>
        <div><strong>Lokasi:</strong> <?= e($report['location_name']) ?> (<?= e($report['location_building']) ?>)</div>
        <div><strong>Tanggal:</strong> <?= format_date($report['event_date']) ?> <?= e($report['event_time'] ?? '') ?></div>
        <div><strong>Warna / Merek:</strong> <?= e($report['color'] ?: '-') ?> / <?= e($report['brand'] ?: '-') ?></div>
        <div><strong>Pelapor:</strong> <?= e($report['author_name']) ?></div>
        <div><strong>Email Kontak:</strong> <?= e($report['author_email']) ?></div>
      </div>
    </div>

    <!-- Private Characteristics -->
    <div style="background: #fff8e1; border: 1px solid #ffe082; padding: 1.25rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem;">
      <div style="font-weight: 700; font-size: 0.8rem; text-transform: uppercase; color: #b78103; margin-bottom: 0.25rem;">
        Ciri Khusus Rahasia dari Pelapor:
      </div>
      <div style="font-size: 0.9rem; color: #5d4037;">
        <?= e($report['private_details'] ?: 'Pelapor tidak menyertakan ciri rahasia khusus.') ?>
      </div>
    </div>

    <!-- Images -->
    <?php if (!empty($report['images'])): ?>
      <div>
        <h4 style="font-size: 0.95rem; margin-bottom: 0.5rem;">Foto Bukti Lampiran:</h4>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <?php foreach ($report['images'] as $img): ?>
            <a href="<?= asset($img['image_path']) ?>" target="_blank">
              <img src="<?= asset($img['image_path']) ?>" alt="Bukti" style="width: 100px; height: 75px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Right Column: Status Change & Action Box -->
  <div>
    <div class="card" style="padding: 1.75rem; margin-bottom: 2rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 1rem;">Perbarui Status Operasional</h3>

      <form action="<?= url('/admin/report-status.php') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $report['id'] ?>">

        <div class="form-group">
          <label class="form-label">Status Baru</label>
          <select name="status" class="form-control" required>
            <option value="published" <?= $report['status'] === 'published' ? 'selected' : '' ?>>published (Terbit di Katalog Publik)</option>
            <option value="pending_review" <?= $report['status'] === 'pending_review' ? 'selected' : '' ?>>pending_review (Perlu Moderasi)</option>
            <option value="claim_pending" <?= $report['status'] === 'claim_pending' ? 'selected' : '' ?>>claim_pending (Sedang Dalam Klaim)</option>
            <option value="returned" <?= $report['status'] === 'returned' ? 'selected' : '' ?>>returned (Sudah Dikembalikan ke Pemilik)</option>
            <option value="resolved" <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>resolved (Selesai)</option>
            <option value="rejected" <?= $report['status'] === 'rejected' ? 'selected' : '' ?>>rejected (Ditolak / Laporan Palsu)</option>
            <option value="archived" <?= $report['status'] === 'archived' ? 'selected' : '' ?>>archived (Diarsipkan)</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Catatan Pembaruan (Disimpan ke Log Audit)</label>
          <textarea name="note" class="form-control" placeholder="Tuliskan alasan perubahan status operasional..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Terapkan Perubahan Status</button>
      </form>
    </div>

    <!-- Connected Claims -->
    <div class="card" style="padding: 1.75rem;">
      <h3 style="font-size: 1.15rem; margin-bottom: 1rem;">Klaim Terkait Barang Ini (<?= count($claims) ?>)</h3>
      <?php if (!empty($claims)): ?>
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem;">
          <?php foreach ($claims as $c): ?>
            <li style="padding: 0.75rem; background: var(--color-paper); border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center;">
              <div>
                <strong><?= e($c['claimant_name']) ?></strong>
                <div style="font-size: 0.78rem; color: var(--color-muted);"><?= format_datetime($c['created_at']) ?></div>
              </div>
              <div style="display: flex; align-items: center; gap: 0.5rem;">
                <?= status_badge($c['status']) ?>
                <a href="<?= url('/admin/claim-review.php?id=' . $c['id']) ?>" class="btn btn-secondary btn-sm">Buka Klaim</a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p style="font-size: 0.85rem; color: var(--color-muted);">Belum ada klaim diajukan untuk barang ini.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
