<?php
$pager = $pagination ?? $results ?? null;
if (!empty($pager['total_pages']) && (int)$pager['total_pages'] > 1):
  $current = (int)($pager['page'] ?? 1);
  $total = (int)$pager['total_pages'];
  $queryParams = $_GET;
?>
  <nav class="pagination-modern" aria-label="Navigasi halaman">
    <?php if ($current > 1): ?>
      <?php $queryParams['page'] = $current - 1; ?>
      <a href="?<?= e(http_build_query($queryParams)) ?>" class="page-btn">&larr; Sebelumnya</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total; $i++): ?>
      <?php if ($i === 1 || $i === $total || ($i >= $current - 2 && $i <= $current + 2)): ?>
        <?php $queryParams['page'] = $i; ?>
        <a
          href="?<?= e(http_build_query($queryParams)) ?>"
          class="page-btn <?= $i === $current ? 'active' : '' ?>"
          <?= $i === $current ? 'aria-current="page"' : '' ?>
        >
          <?= $i ?>
        </a>
      <?php elseif ($i === $current - 3 || $i === $current + 3): ?>
        <span class="tt-subtle px-1" aria-hidden="true">&hellip;</span>
      <?php endif; ?>
    <?php endfor; ?>

    <?php if ($current < $total): ?>
      <?php $queryParams['page'] = $current + 1; ?>
      <a href="?<?= e(http_build_query($queryParams)) ?>" class="page-btn">Selanjutnya &rarr;</a>
    <?php endif; ?>
  </nav>
<?php endif; ?>
