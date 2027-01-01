<div class="row g-4">
  <?php foreach ($items as $item): ?>
    <div class="col-md-4" data-title="<?= e($item['title']) ?>" data-type="<?= e($item['report_type']) ?>"
         data-category="<?= e($item['category']) ?>" data-location="<?= e($item['location']) ?>">
      <article class="box-card">
        <img src="<?= e($item['image_path'] ?: 'images/no-photo.svg') ?>" class="card-photo" alt="<?= e($item['title']) ?>" loading="lazy">
        <div class="p-3">
          <div class="d-flex justify-content-between mb-2">
            <span class="<?= $item['report_type'] === 'Lost' ? 'badge-lost' : 'badge-found' ?>"><?= e($item['report_type']) ?></span>
            <small><?= e($item['category']) ?> · <?= e($item['color']) ?></small>
          </div>
          <h3 class="h5 fw-bold"><?= e($item['title']) ?></h3>
          <p class="small text-muted"><?= nl2br(e($item['description'])) ?></p>
          <p class="small border-top pt-2"><?= e($item['location']) ?> · <?= e($item['event_date']) ?></p>
          <?php if ($userId): ?>
            <details><summary>Contact reporter</summary><?= e($item['contact_method']) ?> · <?= e($item['contact']) ?></details>
          <?php else: ?>
            <a href="login.php?contact=1">Log in to contact the reporter</a>
          <?php endif ?>
        </div>
      </article>
    </div>
  <?php endforeach ?>
</div>
<p id="empty" class="text-muted py-4" <?= $items ? 'hidden' : '' ?>>No active reports to show.</p>
