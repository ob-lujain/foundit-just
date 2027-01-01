<?php
require 'includes/init.php';
requireLogin();
require 'includes/options.php';
require 'includes/photos.php';

if ($isPost) {
    $type = field('report_type');
    $name = field('title');
    $description = field('description');
    $category = field('category');
    $color = field('color');
    $location = field('location');
    $date = field('event_date');
    $parsed = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $date) ? DateTime::createFromFormat('!Y-m-d', $date) : false;
    $image = null;

    if (!$name || !$description || !$color || mb_strlen($name) > 120 ||
        mb_strlen($description) > 2000 || mb_strlen($color) > 50) {
        $error = 'Check the item name, color and description.';
    } elseif (!in_array($type, ['Lost','Found'], true) || !in_array($category, $categories, true)
        || !in_array($location, array_merge(...array_values($locations)), true)) {
        $error = 'Choose valid report options.';
    } elseif (!$parsed || $parsed->format('Y-m-d') !== $date || $date < '1000-01-01') {
        $error = 'Enter a valid date.';
    } else {
        try {
            if (($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $image = savePhoto($_FILES['photo']);
            }
            runQuery('INSERT INTO items
                (user_id,report_type,title,description,category,color,location,event_date,image_path)
                VALUES (?,?,?,?,?,?,?,?,?)',
                [$userId,$type,$name,$description,$category,$color,$location,$date,$image]);
            redirect('my-reports.php');
        } catch (InvalidArgumentException $ex) {
            $error = $ex->getMessage();
        } catch (PDOException $ex) {
            removePhoto($image);
            throw $ex;
        }
    }
}
$title = 'Report an Item';
require 'includes/header.php';
?>
<main class="container py-5 report-form">
  <h1 class="main-heading">Report an Item</h1>
  <p class="text-muted">Reports are public. Keep contact information and sensitive details out of descriptions and photos.</p>
  <form class="box-card p-4" method="post" enctype="multipart/form-data">
    <?= csrf() ?>
    <?php if (isset($error)): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif ?>
    <label>Report Type *
      <select name="report_type" class="form-select" required><?php options(['Lost','Found'], field('report_type')); ?></select>
    </label>
    <label>Item Name *
      <input class="form-control" name="title" value="<?= e(field('title')) ?>" maxlength="120" required>
    </label>
    <div class="row">
      <label class="col-md-6">Category *
        <select name="category" class="form-select" required><?php options($categories, field('category')); ?></select>
      </label>
      <label class="col-md-6">Color *
        <input name="color" class="form-control" value="<?= e(field('color')) ?>" maxlength="50" required>
      </label>
      <label class="col-md-6">JUST Campus Location *
        <select name="location" class="form-select" required>
          <option value="">Select location</option>
          <?php locationOptions(field('location')); ?>
        </select>
      </label>
      <label class="col-md-6">Date *
        <input type="date" name="event_date" class="form-control" value="<?= e(field('event_date')) ?>" required>
      </label>
    </div>
    <label>Description *
      <textarea name="description" class="form-control" rows="3" maxlength="2000" required><?= e(field('description')) ?></textarea>
    </label>
    <label>Item Photo (optional, JPEG or PNG, up to 2 MiB)
      <input type="file" name="photo" id="photo" class="form-control" accept="image/jpeg,image/png">
    </label>
    <img id="preview" alt="Upload preview" hidden>
    <button id="clear" type="button" class="btn btn-link" hidden>Remove photo</button>
    <button class="btn btn-green">Submit Report</button>
  </form>
</main>
<?php require 'includes/footer.php'; ?>
