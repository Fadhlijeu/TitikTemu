<?php
$flashSuccess = \App\Core\Session::flash('success');
$flashError = \App\Core\Session::flash('error');
$flashWarning = \App\Core\Session::flash('warning');
$flashInfo = \App\Core\Session::flash('info');
$flashErrors = \App\Core\Session::flash('errors');
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success" role="alert">
    <div class="d-flex align-items-start gap-2">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0 mt-1" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
      <div><?= e((string)$flashSuccess) ?></div>
    </div>
    <button type="button" class="alert-dismiss-btn" aria-label="Tutup pemberitahuan">&times;</button>
  </div>
<?php endif; ?>

<?php if ($flashWarning): ?>
  <div class="alert alert-warning" role="alert">
    <div class="d-flex align-items-start gap-2">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0 mt-1" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
      <div><?= e((string)$flashWarning) ?></div>
    </div>
    <button type="button" class="alert-dismiss-btn" aria-label="Tutup pemberitahuan">&times;</button>
  </div>
<?php endif; ?>

<?php if ($flashInfo): ?>
  <div class="alert alert-info" role="alert">
    <div class="d-flex align-items-start gap-2">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0 mt-1" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
      <div><?= e((string)$flashInfo) ?></div>
    </div>
    <button type="button" class="alert-dismiss-btn" aria-label="Tutup pemberitahuan">&times;</button>
  </div>
<?php endif; ?>

<?php if ($flashError): ?>
  <div class="alert alert-danger" role="alert">
    <div class="d-flex align-items-start gap-2">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0 mt-1" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      <div><?= e((string)$flashError) ?></div>
    </div>
    <button type="button" class="alert-dismiss-btn" aria-label="Tutup pemberitahuan">&times;</button>
  </div>
<?php endif; ?>

<?php if ($flashErrors && is_array($flashErrors)): ?>
  <div class="alert alert-danger" role="alert">
    <div class="d-flex align-items-start gap-2">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="flex-shrink-0 mt-1" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      <div>
        <div class="fw-bold font-display mb-1">Terdapat kesalahan input:</div>
        <ul class="mb-0 ps-3">
          <?php foreach ($flashErrors as $field => $messages): ?>
            <?php foreach ((array)$messages as $msg): ?>
              <li><?= e((string)$msg) ?></li>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <button type="button" class="alert-dismiss-btn" aria-label="Tutup pemberitahuan">&times;</button>
  </div>
<?php endif; ?>
