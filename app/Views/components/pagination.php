<?php
$pager = $pagination ?? $results ?? null;
if (!empty($pager['total_pages']) && (int)$pager['total_pages'] > 1):
  $current = (int)($pager['page'] ?? 1);
  $total = (int)$pager['total_pages'];
  $queryParams = $_GET;
?>
  <nav class="tt-pagination" aria-label="Navigasi halaman">
    <?php if ($current > 1): ?>
      <?php $queryParams['page'] = $current - 1; ?>
      <a href="?<?= e(http_build_query($queryParams)) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Sebelumnya
      </a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total; $i++): ?>
      <?php if ($i === 1 || $i === $total || ($i >= $current - 2 && $i <= $current + 2)): ?>
        <?php $queryParams['page'] = $i; ?>
        <a
          href="?<?= e(http_build_query($queryParams)) ?>"
          class="btn-tt btn-tt-sm <?= $i === $current ? 'btn-tt-primary' : 'btn-tt-secondary' ?>"
          <?= $i === $current ? 'aria-current="page"' : '' ?>
        >
          <?= $i ?>
        </a>
      <?php elseif ($i === $current - 3 || $i === $current + 3): ?>
        <span class="tt-pagination-ellipsis" aria-hidden="true">&hellip;</span>
      <?php endif; ?>
    <?php endfor; ?>

    <?php if ($current < $total): ?>
      <?php $queryParams['page'] = $current + 1; ?>
      <a href="?<?= e(http_build_query($queryParams)) ?>" class="btn-tt btn-tt-secondary btn-tt-sm">
        Selanjutnya
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </a>
    <?php endif; ?>
  </nav>
<?php endif; ?>
