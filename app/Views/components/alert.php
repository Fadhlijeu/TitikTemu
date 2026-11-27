<?php
$flashSuccess = \App\Core\Session::flash('success');
$flashError = \App\Core\Session::flash('error');
$flashWarning = \App\Core\Session::flash('warning');
$flashInfo = \App\Core\Session::flash('info');
$flashErrors = \App\Core\Session::flash('errors');
?>

<?php if ($flashSuccess): ?>
  <div class="tt-alert tt-alert-success alert-dismissible" role="alert">
    <div class="tt-alert-content">
      <span class="tt-alert-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
      </span>
      <div><?= e((string)$flashSuccess) ?></div>
    </div>
    <button type="button" class="tt-alert-close" data-dismiss-alert aria-label="Tutup pemberitahuan">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>
<?php endif; ?>

<?php if ($flashWarning): ?>
  <div class="tt-alert tt-alert-warning alert-dismissible" role="alert">
    <div class="tt-alert-content">
      <span class="tt-alert-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
      </span>
      <div><?= e((string)$flashWarning) ?></div>
    </div>
    <button type="button" class="tt-alert-close" data-dismiss-alert aria-label="Tutup pemberitahuan">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>
<?php endif; ?>

<?php if ($flashInfo): ?>
  <div class="tt-alert tt-alert-info alert-dismissible" role="alert">
    <div class="tt-alert-content">
      <span class="tt-alert-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
      </span>
      <div><?= e((string)$flashInfo) ?></div>
    </div>
    <button type="button" class="tt-alert-close" data-dismiss-alert aria-label="Tutup pemberitahuan">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>
<?php endif; ?>

<?php if ($flashError): ?>
  <div class="tt-alert tt-alert-danger alert-dismissible" role="alert">
    <div class="tt-alert-content">
      <span class="tt-alert-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </span>
      <div><?= e((string)$flashError) ?></div>
    </div>
    <button type="button" class="tt-alert-close" data-dismiss-alert aria-label="Tutup pemberitahuan">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>
<?php endif; ?>

<?php if ($flashErrors && is_array($flashErrors)): ?>
  <div class="tt-alert tt-alert-danger alert-dismissible" role="alert">
    <div class="tt-alert-content">
      <span class="tt-alert-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
      </span>
      <div>
        <div class="tt-alert-title">Terdapat kesalahan input:</div>
        <ul class="tt-alert-list">
          <?php foreach ($flashErrors as $field => $messages): ?>
            <?php foreach ((array)$messages as $msg): ?>
              <li><?= e((string)$msg) ?></li>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <button type="button" class="tt-alert-close" data-dismiss-alert aria-label="Tutup pemberitahuan">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>
<?php endif; ?>
