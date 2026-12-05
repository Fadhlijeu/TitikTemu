<?php
$pager = $pagination ?? $results ?? null;
if (!empty($pager['total_pages']) && (int)$pager['total_pages'] > 1):
  $current = (int)($pager['page'] ?? 1);
  $totalPages = (int)$pager['total_pages'];
  $totalRows = (int)($pager['total'] ?? 0);
  $queryParams = $_GET;
?>
  <nav class="pagination-shell" aria-label="Navigasi halaman">
    <div class="pagination-modern">
      <?php if ($current > 1): ?>
        <?php $queryParams['page'] = $current - 1; ?>
        <a href="?<?= e(http_build_query($queryParams)) ?>" class="page-btn page-btn--nav" aria-label="Halaman sebelumnya">
          <span aria-hidden="true">&larr;</span>
          <span class="page-btn-label">Sebelumnya</span>
        </a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php if ($i === 1 || $i === $totalPages || ($i >= $current - 1 && $i <= $current + 1)): ?>
          <?php $queryParams['page'] = $i; ?>
          <a
            href="?<?= e(http_build_query($queryParams)) ?>"
            class="page-btn <?= $i === $current ? 'active' : '' ?>"
            <?= $i === $current ? 'aria-current="page"' : '' ?>
          >
            <?= $i ?>
          </a>
        <?php elseif ($i === $current - 2 || $i === $current + 2): ?>
          <span class="tt-subtle px-1" aria-hidden="true">&hellip;</span>
        <?php endif; ?>
      <?php endfor; ?>

      <?php if ($current < $totalPages): ?>
        <?php $queryParams['page'] = $current + 1; ?>
        <a href="?<?= e(http_build_query($queryParams)) ?>" class="page-btn page-btn--nav" aria-label="Halaman selanjutnya">
          <span class="page-btn-label">Selanjutnya</span>
          <span aria-hidden="true">&rarr;</span>
        </a>
      <?php endif; ?>
    </div>
    <?php if ($totalRows > 0): ?>
      <div class="pagination-meta font-mono">
        Halaman <?= $current ?> dari <?= $totalPages ?> &bull; <?= $totalRows ?> total data
      </div>
    <?php endif; ?>
  </nav>
<?php endif; ?>
