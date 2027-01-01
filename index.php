<?php
require 'includes/init.php';
require 'includes/listings.php';
$items = listings(true);
$title = 'Home';
require 'includes/header.php';
?>
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <p class="fw-bold mb-2" style="color: #C65D3B;">Jordan University of Science &amp; Technology (JUST)</p>
          <h1 class="display-4 main-heading mb-3">Lost something? Let's help you find it.</h1>
          <p class="text-muted mb-4">
            A simple website for JUST students to report lost items, post found items on campus, and search by location.
          </p>
          <a href="report.php" class="btn btn-green me-2">Report Lost Item</a>
          <a href="items.php?type=Found" class="btn btn-light-outline">Browse Found Items</a>
        </div>
        <div class="col-lg-6">
          <div class="hero-visual">
            <img src="images/home.png" alt="Backpack" class="hero-photo">

          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="steps-bg py-5">
    <div class="container">
      <h2 class="h3 fw-bold mb-4">How It Works</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="box-card p-4">
            <h4 class="h5 fw-bold">1. Report an Item</h4>
            <p class="text-muted small mb-0">Fill out a short form with the item name, color, and JUST building location.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="box-card p-4">
            <h4 class="h5 fw-bold">2. Explore Items</h4>
            <p class="text-muted small mb-0">Search by name, category, report type or campus location.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="box-card p-4">
            <h4 class="h5 fw-bold">3. Reconnect</h4>
            <p class="text-muted small mb-0">Find your item and mark your report as resolved in My Reports.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 fw-bold mb-0">Recently Reported Items</h2>
        <a href="items.php" class="fw-bold text-decoration-none" style="color: #C65D3B;">View All &rarr;</a>
      </div>
      <?php require 'includes/cards.php'; ?>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
