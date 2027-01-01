<?php
require 'includes/init.php';
require 'includes/options.php';
require 'includes/listings.php';
$items = listings();
$title = 'Explore Items';
require 'includes/header.php';
?>
<main class="container py-5">
  <h1 class="main-heading mb-4">Explore Items</h1>
  <div class="box-card p-4 mb-4">
    <div class="row g-3" id="filters">
      <label class="col-md-3">Search
        <input type="search" id="search" class="form-control" placeholder="Item name…">
      </label>
      <label class="col-md-2">Type
        <select id="type" class="form-select">
          <option value="">All types</option>
          <?php options(['Lost','Found'], ($_GET['type'] ?? '') === 'Found' ? 'Found' : ''); ?>
        </select>
      </label>
      <label class="col-md-3">Category
        <select id="category" class="form-select">
          <option value="">All categories</option>
          <?php options($categories, ''); ?>
        </select>
      </label>
      <label class="col-md-4">JUST Location
        <select id="location" class="form-select">
          <option value="">All locations</option>
          <?php locationOptions(''); ?>
        </select>
      </label>
    </div>
    <a href="items.php" class="btn btn-light-outline btn-sm mt-3">Reset Filters</a>
  </div>
  <?php require 'includes/cards.php'; ?>
</main>
<?php require 'includes/footer.php'; ?>
