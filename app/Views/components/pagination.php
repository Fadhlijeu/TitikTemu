<?php if (!empty($results['total_pages']) && $results['total_pages'] > 1): ?>
  <nav style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 2rem;">
    <?php
      $current = $results['page'];
      $total = $results['total_pages'];
      $queryParams = $_GET;
    ?>

    <?php if ($current > 1): ?>
      <?php $queryParams['page'] = $current - 1; ?>
      <a href="?<?= http_build_query($queryParams) ?>" class="btn btn-secondary btn-sm">&larr; Sebelumnya</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total; $i++): ?>
      <?php if ($i == 1 || $i == $total || ($i >= $current - 2 && $i <= $current + 2)): ?>
        <?php $queryParams['page'] = $i; ?>
        <a href="?<?= http_build_query($queryParams) ?>" class="btn <?= $i === $current ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
          <?= $i ?>
        </a>
      <?php elseif ($i == $current - 3 || $i == $current + 3): ?>
        <span style="padding: 0.4rem 0.5rem; color: var(--color-muted);">&hellip;</span>
      <?php endif; ?>
    <?php endfor; ?>

    <?php if ($current < $total): ?>
      <?php $queryParams['page'] = $current + 1; ?>
      <a href="?<?= http_build_query($queryParams) ?>" class="btn btn-secondary btn-sm">Selanjutnya &rarr;</a>
    <?php endif; ?>
  </nav>
<?php endif; ?>
