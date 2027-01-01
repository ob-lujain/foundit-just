<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> - FoundIt JUST</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-bg py-3">
  <div class="container">
    <a class="brand-name" href="index.php">Found<span>It</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav mx-auto gap-2">
        <?php
        $links = ['index.php'=>'Home', 'items.php'=>'Explore Items'];
        if ($userId) $links['my-reports.php'] = 'My Reports';
        else $links += ['login.php'=>'Login', 'register.php'=>'Register'];
        foreach ($links as $url => $label): ?>
          <li class="nav-item"><a class="nav-link <?= $title === $label ? 'active' : '' ?>" href="<?= $url ?>"><?= $label ?></a></li>
        <?php endforeach ?>
      </ul>
      <a href="report.php" class="btn btn-green btn-sm">Report Item</a>
      <?php if ($userId): ?>
        <form method="post" action="logout.php" class="d-inline">
          <?= csrf() ?><button class="btn btn-light-outline btn-sm ms-2">Logout</button>
        </form>
      <?php endif ?>
    </div>
  </div>
</nav>
