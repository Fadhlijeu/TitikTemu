<article class="card item-card">
  <div class="item-card-media">
    <img src="<?= asset($item['primary_image']) ?>" alt="<?= e($item['title']) ?>" class="item-card-img" loading="lazy">
    <div class="item-card-badges">
      <span class="badge-type-<?= $item['report_type'] ?>">
        <?= $item['report_type'] === 'lost' ? 'HILANG' : 'DITEMUKAN' ?>
      </span>
      <?= status_badge($item['status']) ?>
    </div>
  </div>

  <div class="item-card-body">
    <div class="item-card-meta">
      <span style="display: flex; align-items: center; gap: 0.25rem;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
        <?= e($item['location_name']) ?>
      </span>
      &bull;
      <span><?= format_date($item['event_date']) ?></span>
    </div>

    <h3 class="item-card-title">
      <a href="<?= url('/item.php?id=' . $item['id']) ?>"><?= e($item['title']) ?></a>
    </h3>

    <p class="item-card-desc"><?= e($item['description']) ?></p>

    <div class="item-card-footer">
      <span style="font-size: 0.78rem; font-family: var(--font-mono); color: var(--color-muted);">
        #<?= e($item['reference_code']) ?>
      </span>
      <a href="<?= url('/item.php?id=' . $item['id']) ?>" class="btn btn-secondary btn-sm">Lihat Detail &rarr;</a>
    </div>
  </div>
</article>
