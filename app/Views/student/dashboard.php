<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span style="font-family: var(--font-mono); font-size: 0.78rem; text-transform: uppercase; color: var(--color-forest); font-weight: 700;">Workspace Mahasiswa</span>
    <h1 class="font-display" style="font-size: 2.2rem; color: var(--color-ink);">Laporan & Aktivitas Saya</h1>
  </div>
  <div style="display: flex; gap: 0.75rem;">
    <a href="<?= url('/report-create.php?type=lost') ?>" class="btn btn-accent btn-sm">+ Lapor Barang Hilang</a>
    <a href="<?= url('/report-create.php?type=found') ?>" class="btn btn-secondary btn-sm">+ Lapor Barang Temuan</a>
  </div>
</div>

<!-- Tabs: Lost vs Found Reports -->
<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
  <h2 style="font-size: 1.2rem; margin-bottom: 1rem; color: var(--color-ink); display: flex; align-items: center; justify-content: space-between;">
    <span>Barang Hilang yang Saya Laporkan</span>
    <span style="font-size: 0.85rem; font-weight: normal; color: var(--color-muted);"><?= count($lostReports) ?> laporan</span>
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
              <td style="font-family: var(--font-mono); font-weight: 700;">#<?= e($rep['reference_code']) ?></td>
              <td><strong><a href="<?= url('/item.php?id=' . $rep['id']) ?>"><?= e($rep['title']) ?></a></strong></td>
              <td><?= e($rep['location_name']) ?></td>
              <td><?= format_date($rep['event_date']) ?></td>
              <td><?= status_badge($rep['status']) ?></td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 0.35rem;">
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
    <div style="padding: 2rem; text-align: center; color: var(--color-muted); background: var(--color-paper); border-radius: var(--radius-sm);">
      Anda belum membuat laporan barang hilang.
    </div>
  <?php endif; ?>
</div>

<div class="card" style="padding: 1.5rem;">
  <h2 style="font-size: 1.2rem; margin-bottom: 1rem; color: var(--color-ink); display: flex; align-items: center; justify-content: space-between;">
    <span>Barang Temuan yang Saya Laporkan</span>
    <span style="font-size: 0.85rem; font-weight: normal; color: var(--color-muted);"><?= count($foundReports) ?> laporan</span>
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
              <td style="font-family: var(--font-mono); font-weight: 700;">#<?= e($rep['reference_code']) ?></td>
              <td><strong><a href="<?= url('/item.php?id=' . $rep['id']) ?>"><?= e($rep['title']) ?></a></strong></td>
              <td><?= e($rep['location_name']) ?></td>
              <td><?= format_date($rep['event_date']) ?></td>
              <td><?= status_badge($rep['status']) ?></td>
              <td style="text-align: right;">
                <div style="display: inline-flex; gap: 0.35rem;">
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
    <div style="padding: 2rem; text-align: center; color: var(--color-muted); background: var(--color-paper); border-radius: var(--radius-sm);">
      Anda belum membuat laporan barang temuan.
    </div>
  <?php endif; ?>
</div>
