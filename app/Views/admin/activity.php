<?php
$logList = $histories ?? ($activities ?? []);
$totalLogs = (int)($pagination['total'] ?? count($logList));
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Riwayat Aktivitas &amp; Audit Log</h1>
    <p class="tt-muted mb-0 small">Seluruh transisi status laporan dicatat permanen untuk menjamin transparansi rekonsiliasi barang.</p>
  </div>
  <span class="badge-tag badge-neutral font-mono"><?= $totalLogs ?> Catatan</span>
</div>

<!-- Audit Filter Bar -->
<section class="filter-panel" aria-label="Filter audit log">
  <form action="<?= url('/admin/activity.php') ?>" method="GET" class="row g-2 align-items-end">
    <div class="col-12 col-md-5">
      <label class="form-label-modern" for="act-q">Cari Laporan / Aktor / Catatan</label>
      <input type="text" id="act-q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Judul barang, kode #TT..., nama pelaku..." class="form-control-modern">
    </div>

    <div class="col-6 col-md-4">
      <label class="form-label-modern" for="act-status">Status Baru</label>
      <select id="act-status" name="status" class="form-select-modern">
        <option value="">Semua Status Transisi</option>
        <option value="published" <?= ($filters['status'] ?? '') === 'published' ? 'selected' : '' ?>>published</option>
        <option value="pending_review" <?= ($filters['status'] ?? '') === 'pending_review' ? 'selected' : '' ?>>pending_review</option>
        <option value="claim_pending" <?= ($filters['status'] ?? '') === 'claim_pending' ? 'selected' : '' ?>>claim_pending</option>
        <option value="returned" <?= ($filters['status'] ?? '') === 'returned' ? 'selected' : '' ?>>returned</option>
        <option value="resolved" <?= ($filters['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>resolved</option>
        <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>rejected</option>
        <option value="archived" <?= ($filters['status'] ?? '') === 'archived' ? 'selected' : '' ?>>archived</option>
      </select>
    </div>

    <div class="col-6 col-md-3 d-flex gap-2">
      <button type="submit" class="btn-tt btn-tt-primary flex-grow-1">Filter</button>
      <a href="<?= url('/admin/activity.php') ?>" class="btn-tt btn-tt-secondary">Reset</a>
    </div>
  </form>
</section>

<!-- Audit Trail Table -->
<div class="surface-card mb-4">
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Waktu Log</th>
          <th>Laporan Terkait</th>
          <th>Status Lama &rarr; Baru</th>
          <th>Catatan Tindakan</th>
          <th>Aktor / Pelaku</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($logList)): ?>
          <?php foreach ($logList as $act): ?>
            <tr>
              <td class="font-mono tt-muted small tt-col-nowrap" data-label="Waktu"><?= format_datetime($act['created_at']) ?></td>
              <td data-label="Laporan">
                <a
                  href="<?= url('/admin/report-detail.php?id=' . (int)$act['report_id']) ?>"
                  class="item-card-title-link fw-bold font-display tt-truncate-2"
                  title="#<?= e($act['reference_code']) ?> – <?= e($act['report_title']) ?>"
                >
                  <span class="item-card-ref">#<?= e($act['reference_code']) ?></span> &ndash; <?= e($act['report_title']) ?>
                </a>
              </td>
              <td class="tt-col-nowrap" data-label="Transisi">
                <span class="font-mono small tt-muted"><?= e($act['old_status']) ?> &rarr;</span>
                <?= status_badge((string)$act['new_status']) ?>
              </td>
              <td class="small tt-muted" data-label="Catatan">
                <span class="tt-truncate-note" title="<?= e($act['note'] ?: '-') ?>"><?= e($act['note'] ?: '-') ?></span>
              </td>
              <td class="small fw-semibold font-display" data-label="Aktor">
                <span class="tt-truncate-1" title="<?= e($act['actor_name']) ?>"><?= e($act['actor_name']) ?></span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="p-4">
              <div class="empty-state">
                <h2 class="empty-state-title">Tidak Ada Log Aktivitas</h2>
                <p class="empty-state-desc mb-0">Belum ada catatan perubahan status yang cocok dengan filter Anda.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require dirname(__DIR__) . '/components/pagination.php'; ?>
