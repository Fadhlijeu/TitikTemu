<?php
$flashSuccess = \App\Core\Session::flash('success');
$flashError = \App\Core\Session::flash('error');
$flashInfo = \App\Core\Session::flash('info');
$flashErrors = \App\Core\Session::flash('errors');
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
    <div><?= e($flashSuccess) ?></div>
  </div>
<?php endif; ?>

<?php if ($flashError): ?>
  <div class="alert alert-error">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    <div><?= e($flashError) ?></div>
  </div>
<?php endif; ?>

<?php if ($flashInfo): ?>
  <div class="alert alert-info">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
    <div><?= e($flashInfo) ?></div>
  </div>
<?php endif; ?>

<?php if (!empty($flashErrors) && is_array($flashErrors)): ?>
  <div class="alert alert-error">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    <div>
      <strong>Terdapat beberapa kesalahan pengisian:</strong>
      <ul style="margin-top: 0.35rem; padding-left: 1.25rem;">
        <?php foreach ($flashErrors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>
