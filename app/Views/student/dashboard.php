<?php
$lostCount = count($lostReports);
$foundCount = count($foundReports);
$incomingHandovers = $incomingHandovers ?? [];
$activeOutgoingCount = count(array_filter(
    $claims,
    static fn(array $c): bool => in_array($c['status'] ?? '', ['pending', 'handover_pending'], true)
));
$activeIncomingCount = count(array_filter(
    $incomingHandovers,
    static fn(array $h): bool => in_array($h['status'] ?? '', ['pending', 'handover_pending'], true)
));
$activeHandoverCount = $activeOutgoingCount + $activeIncomingCount;
$resolvedCount = count(array_filter(
    array_merge($lostReports, $foundReports),
    static fn(array $r): bool => in_array($r['status'] ?? '', ['returned', 'resolved'], true)
));
$userName = $user['full_name'] ?? (\App\Core\Auth::user()['full_name'] ?? 'Mahasiswa');
$notifications = $notifications ?? [];
$unreadNotificationCount = (int)($unreadNotificationCount ?? 0);
$matchSuggestions = $matchSuggestions ?? [];
?>

<div class="page-header-actions">
  <div>
    <h1 class="h3 fw-bold font-display mb-1">Dashboard Mahasiswa</h1>
    <p class="tt-muted mb-0 small">Selamat datang, <strong><?= e($userName) ?></strong>. Pantau laporan, kecocokan sistem, notifikasi, dan status klaim Anda.</p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn-tt btn-tt-lost">
      + Lapor Barang Hilang
    </a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn-tt btn-tt-primary">
      + Lapor Barang Temuan
    </a>
  </div>
</div>

<!-- Summary Bento Metrics -->
<div class="bento-grid">
  <div class="bento-card bento-lost">
    <div class="bento-card-header">
      <span class="bento-card-label tt-lost-text">Laporan Hilang</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </div>
    </div>
    <div class="bento-card-number tt-lost-text"><?= $lostCount ?></div>
    <div class="bento-card-sub font-mono">Laporan barang hilang Anda</div>
  </div>

  <div class="bento-card bento-found">
    <div class="bento-card-header">
      <span class="bento-card-label tt-found-text">Laporan Temuan</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number tt-found-text"><?= $foundCount ?></div>
    <div class="bento-card-sub font-mono">Barang temuan dilaporkan</div>
  </div>

  <div class="bento-card">
    <div class="bento-card-header">
      <span class="bento-card-label">Serah Terima Aktif</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= $activeHandoverCount ?></div>
    <div class="bento-card-sub font-mono">Antar mahasiswa / verifikasi</div>
  </div>

  <div class="bento-card bento-returned">
    <div class="bento-card-header">
      <span class="bento-card-label">Laporan Selesai</span>
      <div class="bento-card-icon-pill">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </div>
    </div>
    <div class="bento-card-number"><?= $resolvedCount ?></div>
    <div class="bento-card-sub font-mono">Tuntas / dikembalikan</div>
  </div>
</div>

<!-- Incoming P2P Handover Requests -->
<?php
$actionableIncoming = array_values(array_filter(
    $incomingHandovers,
    static fn(array $h): bool => in_array($h['status'] ?? '', ['pending', 'handover_pending'], true)
));
?>
<?php if (!empty($actionableIncoming)): ?>
  <section class="surface-card mb-4" aria-label="Permintaan serah terima masuk">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">
        Permintaan Serah Terima Masuk
      </h2>
      <a href="<?= url('/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Kelola Semua &rarr;</a>
    </div>
    <div class="table-responsive-wrap">
      <table class="table-modern table-modern--stackable">
        <thead>
          <tr>
            <th>Laporan &amp; Jenis</th>
            <th>Dari Mahasiswa</th>
            <th>Status</th>
            <th class="text-end">Tindakan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($actionableIncoming, 0, 5) as $ih): ?>
            <?php $isOffer = ($ih['interaction_type'] ?? 'claim') === 'found_offer'; ?>
            <tr>
              <td data-label="Laporan">
                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                  <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                    <?= $isOffer ? 'PENEMUAN' : 'KLAIM MILIK' ?>
                  </span>
                  <span class="item-card-ref">#<?= e($ih['reference_code']) ?></span>
                </div>
                <a href="<?= url('/item.php?id=' . (int)$ih['report_id'] . '#serah-terima') ?>" class="fw-bold font-display item-card-title-link">
                  <?= e($ih['report_title']) ?>
                </a>
              </td>
              <td class="small" data-label="Dari Mahasiswa">
                <strong><?= e($ih['claimant_name']) ?></strong>
                <div class="tt-muted font-mono"><?= format_datetime($ih['created_at']) ?></div>
              </td>
              <td data-label="Status"><?= status_badge((string)$ih['status']) ?></td>
              <td class="text-end text-nowrap" data-label="Tindakan">
                <a href="<?= url('/item.php?id=' . (int)$ih['report_id'] . '#serah-terima') ?>" class="btn-tt btn-tt-primary btn-tt-sm">
                  Tinjau &amp; Proses &rarr;
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>

<!-- Notifications Center -->
<section class="surface-card mb-4" aria-label="Pusat notifikasi mahasiswa">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
      Notifikasi Terbaru
      <?php if ($unreadNotificationCount > 0): ?>
        <span class="nav-notif-badge"><?= $unreadNotificationCount ?></span>
      <?php endif; ?>
    </h2>

    <?php if (!empty($notifications)): ?>
      <form action="<?= url('/notifications-read.php') ?>" method="POST">
        <?= csrf_field() ?>
        <button type="submit" class="btn-tt btn-tt-secondary btn-tt-sm">
          Tandai Semua Dibaca
        </button>
      </form>
    <?php endif; ?>
  </div>

  <?php if (!empty($notifications)): ?>
    <ul class="notif-list">
      <?php foreach ($notifications as $notif): ?>
        <?php $isUnread = (int)($notif['is_read'] ?? 0) === 0; ?>
        <li class="notif-item <?= $isUnread ? 'is-unread' : '' ?>">
          <div class="d-flex align-items-start gap-2">
            <?php if ($isUnread): ?>
              <span class="notif-dot" aria-label="Belum dibaca"></span>
            <?php endif; ?>
            <div>
              <div class="fw-bold font-display small">
                <?php if (!empty($notif['link_url'])): ?>
                  <a href="<?= url((string)$notif['link_url']) ?>" class="item-card-title-link">
                    <?= e($notif['title']) ?>
                  </a>
                <?php else: ?>
                  <?= e($notif['title']) ?>
                <?php endif; ?>
              </div>
              <div class="tt-muted small"><?= e($notif['message']) ?></div>
              <div class="notif-meta mt-1"><?= format_datetime($notif['created_at']) ?></div>
            </div>
          </div>

          <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <?php if (!empty($notif['link_url'])): ?>
              <a href="<?= url((string)$notif['link_url']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Buka</a>
            <?php endif; ?>
            <?php if ($isUnread): ?>
              <form action="<?= url('/notifications-read.php') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="notification_id" value="<?= (int)$notif['id'] ?>">
                <button type="submit" class="btn-tt btn-tt-ghost btn-tt-sm">Tandai Dibaca</button>
              </form>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <div class="surface-card-body">
      <div class="empty-state">
        <h3 class="empty-state-title">Belum Ada Notifikasi</h3>
        <p class="empty-state-desc mb-0">Pembaruan klaim, status laporan, dan pesan sistem akan tampil di sini.</p>
      </div>
    </div>
  <?php endif; ?>
</section>

<!-- ItemMatcher Suggestions for User's Lost Reports -->
<?php if (!empty($matchSuggestions)): ?>
  <section class="surface-card mb-4" aria-label="Rekomendasi kecocokan barang temuan">
    <div class="surface-card-header">
      <h2 class="surface-card-title font-display">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        Rekomendasi Kecocokan Sistem (Barang Temuan)
      </h2>
      <span class="status-chip chip-published font-mono">MATCHING AKTIF</span>
    </div>

    <div class="surface-card-body">
      <?php foreach ($lostReports as $lostRep): ?>
        <?php $repMatches = $matchSuggestions[(int)$lostRep['id']] ?? []; ?>
        <?php if (!empty($repMatches)): ?>
          <div class="mb-4">
            <div class="small fw-semibold mb-2">
              Untuk laporan hilang Anda:
              <a href="<?= url('/item.php?id=' . (int)$lostRep['id']) ?>" class="item-card-title-link fw-bold">
                #<?= e($lostRep['reference_code']) ?> &bull; <?= e($lostRep['title']) ?>
              </a>
            </div>
            <div class="match-card-list">
              <?php foreach ($repMatches as $m): ?>
                <article class="match-card">
                  <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="badge-tag badge-found">TEMUAN</span>
                    <span class="match-score-pill">Skor <?= (int)$m['match_score'] ?></span>
                  </div>
                  <h3 class="item-card-title mb-1">
                    <a href="<?= url('/item.php?id=' . (int)$m['id']) ?>" class="item-card-title-link">
                      <?= e($m['title']) ?>
                    </a>
                  </h3>
                  <div class="tt-muted small"><?= e($m['location_name']) ?> &bull; <?= format_date($m['event_date']) ?></div>
                  <?php if (!empty($m['match_reasons'])): ?>
                    <div class="d-flex flex-wrap gap-1 mt-1">
                      <?php foreach (array_slice($m['match_reasons'], 0, 3) as $reason): ?>
                        <span class="match-reason-pill"><?= e($reason) ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                  <div class="mt-auto pt-2 border-top d-flex gap-2">
                    <a href="<?= url('/item.php?id=' . (int)$m['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm flex-grow-1">Detail</a>
                    <a href="<?= url('/claim-create.php?report_id=' . (int)$m['id']) ?>" class="btn-tt btn-tt-primary btn-tt-sm flex-grow-1">Klaim</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<!-- Lost Reports Table -->
<section class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <span class="badge-tag badge-lost">HILANG</span>
      Barang Hilang yang Saya Laporkan
    </h2>
    <span class="badge-tag badge-neutral font-mono"><?= $lostCount ?> Laporan</span>
  </div>
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Kode Ref</th>
          <th>Nama Barang</th>
          <th>Lokasi Terakhir</th>
          <th>Tanggal Kejadian</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($lostReports)): ?>
          <?php foreach ($lostReports as $rep): ?>
            <?php $isLocked = in_array($rep['status'], ['claim_pending', 'returned', 'resolved'], true); ?>
            <tr>
              <td class="font-mono fw-bold tt-muted" data-label="Kode Ref">#<?= e($rep['reference_code']) ?></td>
              <td data-label="Nama Barang">
                <a href="<?= url('/item.php?id=' . (int)$rep['id']) ?>" class="fw-bold font-display item-card-title-link">
                  <?= e($rep['title']) ?>
                </a>
              </td>
              <td class="small tt-muted" data-label="Lokasi"><?= e($rep['location_name']) ?></td>
              <td class="small tt-muted font-mono text-nowrap" data-label="Tanggal"><?= format_date($rep['event_date']) ?></td>
              <td data-label="Status"><?= status_badge((string)$rep['status']) ?></td>
              <td class="text-end text-nowrap" data-label="Aksi">
                <?php if (!$isLocked): ?>
                  <div class="d-inline-flex gap-1">
                    <a href="<?= url('/report-edit.php?id=' . (int)$rep['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Edit</a>
                    <form
                      action="<?= url('/report-delete.php') ?>"
                      method="POST"
                      class="d-inline"
                      data-confirm="Apakah Anda yakin ingin menghapus laporan #<?= e($rep['reference_code']) ?> beserta lampirannya?"
                      data-confirm-title="Hapus Laporan"
                      data-confirm-ok="Ya, Hapus"
                      data-confirm-variant="danger"
                    >
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$rep['id'] ?>">
                      <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Hapus</button>
                    </form>
                  </div>
                <?php else: ?>
                  <a href="<?= url('/item.php?id=' . (int)$rep['id']) ?>" class="btn-tt btn-tt-ghost btn-tt-sm">Lihat Detail</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 tt-muted small">Anda belum membuat laporan kehilangan barang.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Found Reports Table -->
<section class="surface-card mb-4">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">
      <span class="badge-tag badge-found">TEMUAN</span>
      Barang Temuan yang Saya Laporkan
    </h2>
    <span class="badge-tag badge-neutral font-mono"><?= $foundCount ?> Laporan</span>
  </div>
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Kode Ref</th>
          <th>Nama Barang</th>
          <th>Lokasi Ditemukan</th>
          <th>Tanggal Kejadian</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($foundReports)): ?>
          <?php foreach ($foundReports as $rep): ?>
            <?php $isLocked = in_array($rep['status'], ['claim_pending', 'returned', 'resolved'], true); ?>
            <tr>
              <td class="font-mono fw-bold tt-muted" data-label="Kode Ref">#<?= e($rep['reference_code']) ?></td>
              <td data-label="Nama Barang">
                <a href="<?= url('/item.php?id=' . (int)$rep['id']) ?>" class="fw-bold font-display item-card-title-link">
                  <?= e($rep['title']) ?>
                </a>
              </td>
              <td class="small tt-muted" data-label="Lokasi"><?= e($rep['location_name']) ?></td>
              <td class="small tt-muted font-mono text-nowrap" data-label="Tanggal"><?= format_date($rep['event_date']) ?></td>
              <td data-label="Status"><?= status_badge((string)$rep['status']) ?></td>
              <td class="text-end text-nowrap" data-label="Aksi">
                <?php if (!$isLocked): ?>
                  <div class="d-inline-flex gap-1">
                    <a href="<?= url('/report-edit.php?id=' . (int)$rep['id']) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Edit</a>
                    <form
                      action="<?= url('/report-delete.php') ?>"
                      method="POST"
                      class="d-inline"
                      data-confirm="Apakah Anda yakin ingin menghapus laporan #<?= e($rep['reference_code']) ?> beserta lampirannya?"
                      data-confirm-title="Hapus Laporan"
                      data-confirm-ok="Ya, Hapus"
                      data-confirm-variant="danger"
                    >
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int)$rep['id'] ?>">
                      <button type="submit" class="btn-tt btn-tt-danger btn-tt-sm">Hapus</button>
                    </form>
                  </div>
                <?php else: ?>
                  <a href="<?= url('/item.php?id=' . (int)$rep['id']) ?>" class="btn-tt btn-tt-ghost btn-tt-sm">Lihat Detail</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center py-4 tt-muted small">Anda belum membuat laporan penemuan barang.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Quick Claims Preview -->
<section class="surface-card">
  <div class="surface-card-header">
    <h2 class="surface-card-title font-display">Riwayat Klaim &amp; Penemuan Terbaru</h2>
    <a href="<?= url('/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Kelola Semua Serah Terima &rarr;</a>
  </div>
  <div class="table-responsive-wrap">
    <table class="table-modern table-modern--stackable">
      <thead>
        <tr>
          <th>Barang &amp; Jenis</th>
          <th>Waktu Pengajuan</th>
          <th>Status</th>
          <th class="text-end">Tindakan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($claims)): ?>
          <?php foreach (array_slice($claims, 0, 5) as $cl): ?>
            <?php $isOffer = ($cl['interaction_type'] ?? 'claim') === 'found_offer'; ?>
            <tr>
              <td data-label="Barang">
                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                  <span class="badge-tag <?= $isOffer ? 'badge-type-offer' : 'badge-type-claim' ?>">
                    <?= $isOffer ? 'PENEMUAN' : 'KLAIM' ?>
                  </span>
                  <span class="item-card-ref">#<?= e($cl['reference_code']) ?></span>
                </div>
                <a href="<?= url('/item.php?id=' . (int)$cl['report_id']) ?>" class="fw-bold font-display item-card-title-link">
                  <?= e($cl['report_title']) ?>
                </a>
              </td>
              <td class="small tt-muted font-mono text-nowrap" data-label="Waktu"><?= format_datetime($cl['created_at']) ?></td>
              <td data-label="Status"><?= status_badge((string)$cl['status']) ?></td>
              <td class="text-end text-nowrap" data-label="Tindakan">
                <a href="<?= url('/claims.php') ?>" class="btn-tt btn-tt-secondary btn-tt-sm">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center py-4 tt-muted small">Anda belum memiliki pengajuan klaim atau penemuan barang.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
