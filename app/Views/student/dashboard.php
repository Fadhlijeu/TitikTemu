<div class="page-header-actions">
  <div>
    <span style="font-family: var(--tt-font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--tt-forest); font-weight: 700; letter-spacing: 0.05em;">Workspace Mahasiswa</span>
    <h1 class="font-display" style="font-size: clamp(1.85rem, 3vw, 2.4rem); color: var(--tt-ink); margin-top: 0.25rem;">Laporan & Aktivitas Saya</h1>
  </div>
  <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-accent btn-sm">+ Lapor Barang Hilang</a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-secondary btn-sm">+ Lapor Barang Temuan</a>
  </div>
</div>

<!-- Lost Reports Card -->
<div class="card reveal-fade-up" style="padding: 1.5rem; margin-bottom: 2rem;">
  <h2 style="font-size: 1.2rem; margin-bottom: 1.25rem; color: var(--tt-ink); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
    <span>Barang Hilang yang Saya Laporkan</span>
    <span style="font-size: 0.84rem; font-weight: normal; color: var(--tt-muted);"><?= count($lostReports) ?> laporan tercatat</span>
  </h2>

  <?php if (!empty($lostReports)): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode Referensi</th>
            <th>Nama Barang</th>
            <th>Lokasi Terakhir</th>
            <th>Tanggal Kejadian</th>
            <th>Status</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lostReports as $rep): ?>
            <tr>
              <td style="font-family: var(--tt-font-mono); font-weight: 700;">#<?= e($rep['reference_code']) ?></td>
              <td><strong><a href="<?= url('/item.php?id=' . $rep['id']) ?>" style="color: var(--tt-ink); text-decoration: none;"><?= e($rep['title']) ?></a></strong></td>
              <td><?= e($rep['location_name']) ?></td>
              <td><?= format_date($rep['event_date']) ?></td>
              <td><?= status_badge($rep['status']) ?></td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                  <a href="<?= url('/report-edit.php?id=' . $rep['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                  <form action="<?= url('/report-delete.php') ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');" style="display: inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $rep['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 2.5rem 1rem; text-align: center; color: var(--tt-muted); background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px dashed var(--tt-border);">
      <p style="margin: 0; font-size: 0.92rem;">Anda belum membuat laporan barang hilang.</p>
      <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-primary btn-sm" style="margin-top: 1rem;">Buat Laporan Kehilangan Baru &rarr;</a>
    </div>
  <?php endif; ?>
</div>

<!-- Found Reports Card -->
<div class="card reveal-fade-up" style="padding: 1.5rem;">
  <h2 style="font-size: 1.2rem; margin-bottom: 1.25rem; color: var(--tt-ink); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
    <span>Barang Temuan yang Saya Laporkan</span>
    <span style="font-size: 0.84rem; font-weight: normal; color: var(--tt-muted);"><?= count($foundReports) ?> laporan tercatat</span>
  </h2>

  <?php if (!empty($foundReports)): ?>
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode Referensi</th>
            <th>Nama Barang</th>
            <th>Lokasi Ditemukan</th>
            <th>Tanggal Temuan</th>
            <th>Status</th>
            <th style="text-align: right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($foundReports as $rep): ?>
            <tr>
              <td style="font-family: var(--tt-font-mono); font-weight: 700;">#<?= e($rep['reference_code']) ?></td>
              <td><strong><a href="<?= url('/item.php?id=' . $rep['id']) ?>" style="color: var(--tt-ink); text-decoration: none;"><?= e($rep['title']) ?></a></strong></td>
              <td><?= e($rep['location_name']) ?></td>
              <td><?= format_date($rep['event_date']) ?></td>
              <td><?= status_badge($rep['status']) ?></td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                  <a href="<?= url('/report-edit.php?id=' . $rep['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                  <form action="<?= url('/report-delete.php') ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan temuan ini?');" style="display: inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $rep['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="padding: 2.5rem 1rem; text-align: center; color: var(--tt-muted); background: var(--tt-bg); border-radius: var(--tt-radius-sm); border: 1px dashed var(--tt-border);">
      <p style="margin: 0; font-size: 0.92rem;">Anda belum membuat laporan barang temuan.</p>
      <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-secondary btn-sm" style="margin-top: 1rem;">Laporkan Barang Temuan &rarr;</a>
    </div>
  <?php endif; ?>
</div>
