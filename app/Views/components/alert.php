<?php
$flashSuccess = \App\Core\Session::flash('success');
$flashError = \App\Core\Session::flash('error');
$flashErrors = \App\Core\Session::flash('errors');
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert" style="font-size: 0.9rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
    <div><?= e($flashSuccess) ?></div>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if ($flashError): ?>
  <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert" style="font-size: 0.9rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
    <div><?= e($flashError) ?></div>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if ($flashErrors && is_array($flashErrors)): ?>
  <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="font-size: 0.9rem;">
    <div class="fw-bold mb-1">Terdapat kesalahan input:</div>
    <ul class="mb-0 ps-3">
      <?php foreach ($flashErrors as $field => $messages): ?>
        <?php foreach ((array)$messages as $msg): ?>
          <li><?= e($msg) ?></li>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>
