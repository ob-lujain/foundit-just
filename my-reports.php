<?php
require 'includes/init.php';
requireLogin();
require 'includes/photos.php';

if ($isPost) {
    $params = [field('item_id'), $userId];
    if (!ctype_digit($params[0]) || !in_array(field('action'), ['resolve','delete'], true)) {
        http_response_code(400);
        exit('Invalid action.');
    }
    if (field('action') === 'resolve') {
        runQuery("UPDATE items SET status='Resolved' WHERE item_id=? AND user_id=?", $params);
    } else {
        $image = runQuery('SELECT image_path FROM items WHERE item_id=? AND user_id=?', $params)->fetchColumn();
        if (runQuery('DELETE FROM items WHERE item_id=? AND user_id=?', $params)->rowCount()) {
            removePhoto($image);
        }
    }
    redirect('my-reports.php');
}

$items = runQuery('SELECT * FROM items WHERE user_id=? ORDER BY item_id DESC', [$userId])->fetchAll();
$active = count(array_filter($items, fn($item) => $item['status'] === 'Active'));
$title = 'My Reports';
require 'includes/header.php';
?>
<main class="container py-5">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 my-reports-header-actions">
    <h1 class="main-heading">My Reports</h1>
    <span>Total <?= count($items) ?> · Active <?= $active ?> · Resolved <?= count($items)-$active ?></span>
    <a href="report.php" class="btn btn-green btn-sm">+ New Report</a>
  </div>
  <?php if (!$items): ?>
    <p class="box-card p-5 text-center">No reports yet.</p>
  <?php else: ?>
    <div class="box-card p-3 my-reports-table-wrap">
      <table class="table align-middle mb-0">
        <thead><tr><th>Item</th><th>Type</th><th>Location</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr>
              <td class="item-cell">
                <img src="<?= e($item['image_path'] ?: 'images/no-photo.svg') ?>" width="45" height="45" alt="" class="rounded object-fit-cover">
                <?= e($item['title']) ?>
              </td>
              <?php foreach (['report_type','location','event_date','status'] as $key): ?>
                <td><?= e($item[$key]) ?></td>
              <?php endforeach ?>
              <td>
                <form method="post">
                  <?= csrf() ?>
                  <input type="hidden" name="item_id" value="<?= (int)$item['item_id'] ?>">
                  <?php if ($item['status'] === 'Active'): ?>
                    <button class="btn btn-outline-success btn-sm" name="action" value="resolve">Resolve</button>
                  <?php endif ?>
                  <button class="btn btn-outline-danger btn-sm" name="action" value="delete" onclick="return confirm('Delete this report and its uploaded photo?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  <?php endif ?>
</main>
<?php require 'includes/footer.php'; ?>
