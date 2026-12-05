<?php
$totalClaimsCount = (int)($pagination['total'] ?? count($claims));
$searchQ = (string)($searchQuery ?? '');
$qSuffix = $searchQ !== '' ? '&q=' . urlencode($searchQ) : '';
?>
<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Daftar Pengajuan Serah Terima</h1>
    <p class="tt-muted mb-0 small">Pantau dan moderasi (opsional) klaim maupun konfirmasi penemuan antar mahasiswa.</p>
  </div>
  <span class="badge-tag badge-neutral font-mono"><?= $totalClaimsCount ?> Pengajuan</span>
</div>

<section class="filter-panel" aria-label="Filter dan cari pengajuan">
  <div class="d-flex flex-column gap-3">
    <div class="discovery-filter-tabs" role="navigation" aria-label="Filter status serah terima">
      <a href="?status=<?= e($qSuffix) ?>" class="filter-tab text-decoration-none <?= empty($selectedStatus) ? 'active' : '' ?>">Semua</a>
      <a href="?status=pending<?= e($qSuffix) ?>" class="filter-tab text-decoration-none <?= $selectedStatus === 'pending' ? 'active' : '' ?>">Menunggu Tanggapan</a>
      <a href="?status=handover_pending<?= e($qSuffix) ?>" class="filter-tab text-decoration-none <?= $selectedStatus === 'handover_pending' ? 'active' : '' ?>">Siap Serah Terima</a>
      <a href="?status=approved<?= e($qSuffix) ?>" class="filter-tab text-decoration-none <?= $selectedStatus === 'approved' ? 'active' : '' ?>">Selesai</a>
      <a href="?status=rejected<?= e($qSuffix) ?>" class="filter-tab text-decoration-none <?= $selectedStatus === 'rejected' ? 'active' : '' ?>">Ditolak</a>
      <a href="?status=cancelled<?= e($qSuffix) ?>" class="filter-tab text-decoration-none <?= $selectedStatus === 'cancelled' ? 'active' : '' ?>">Dibatalkan</a>
    </div>

    <form action="<?= url('/admin/claims.php') ?>" method="GET" class="row g-2 align-items-end">
      <?php if (!empty($selectedStatus)): ?>
        <input type="hidden" name="status" value="<?= e($selectedStatus) ?>">
      <?php endif; ?>
      <div class="col-12 col-md-8">
        <label class="form-label-modern" for="adm-cl-q">Cari Barang / #Ref / Mahasiswa</label>
        <input type="text" id="adm-cl-q" name="q" value="<?= e($searchQ) ?>" placeholder="Nama barang, #TT-..., nama atau email mahasiswa..." class="form-control-modern">
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button type="submit" class="btn-tt btn-tt-primary flex-grow-1">Cari</button>
        <a href="<?= url('/admin/claims.php') ?>" class="btn-tt btn-tt-secondary">Reset</a>
      </div>
    </form>
  </div>
</section>

<div class="surface-card mb-4">
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Laporan &amp; Jenis</th>
          <th>Pemohon / Penemu</th>
          <th>Tanggal Pengajuan</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($claims)): ?>
          <?php foreach ($claims as $c): ?>
            <?php $isOffer = ($c['interaction_type'] ?? 'claim') === 'found_offer'; ?>
            <tr>
              <td class="font-mono fw-bold tt-muted tt-col-ref" data-label="ID">#<?= (int)$c['id'] ?></td>
              <td data-label="Laporan">
                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                  <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                    <?= $isOffer ? 'PENEMUAN' : 'KLAIM' ?>
                  </span>
                  <span class="item-card-ref">#<?= e($c['reference_code']) ?></span>
                </div>
                <a
                  href="<?= url('/admin/report-detail.php?id=' . (int)$c['report_id']) ?>"
                  class="fw-bold font-display item-card-title-link tt-truncate-2"
                  title="<?= e($c['report_title']) ?>"
                >
                  <?= e($c['report_title']) ?>
                </a>
              </td>
              <td data-label="Pemohon">
                <div class="fw-bold font-display tt-truncate-1" title="<?= e($c['claimant_name']) ?>"><?= e($c['claimant_name']) ?></div>
                <div class="tt-muted small tt-truncate-1" title="<?= e($c['claimant_email']) ?>"><?= e($c['claimant_email']) ?></div>
              </td>
              <td class="small tt-muted font-mono tt-col-nowrap" data-label="Tanggal"><?= format_datetime($c['created_at']) ?></td>
              <td class="tt-col-nowrap" data-label="Status"><?= status_badge((string)$c['status']) ?></td>
              <td class="text-end tt-col-action" data-label="Aksi">
                <a href="<?= url('/admin/claim-review.php?id=' . (int)$c['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
                  Detail &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="p-4">
              <div class="empty-state">
                <h2 class="empty-state-title">Tidak Ada Data Klaim</h2>
                <p class="empty-state-desc mb-0">Tidak ditemukan pengajuan klaim pada status filter yang dipilih.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require dirname(__DIR__) . '/components/pagination.php'; ?>
