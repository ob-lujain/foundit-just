<?php
require 'includes/init.php';
if ($userId) redirect('my-reports.php');

$email = field('email');
if ($isPost) {
    $user = runQuery('SELECT user_id,password_hash FROM users WHERE email = ?', [$email])->fetch();
    $password = $_POST['password'] ?? '';
    if ($user && is_string($password) && strlen($password) <= 72 && !str_contains($password, "\0")
        && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $next = $_SESSION['next'] ?? 'my-reports.php';
        $_SESSION = ['user_id' => $user['user_id']];
        redirect(in_array($next, ['report.php','items.php'], true) ? $next : 'my-reports.php');
    }
    $error = 'Invalid email or password.';
} elseif (isset($_GET['contact'])) {
    $_SESSION['next'] = 'items.php';
}
$title = 'Login';
require 'includes/header.php';
?>
<main class="container py-5 auth">
  <form method="post" class="box-card p-4">
    <h1 class="main-heading">Log in</h1>
    <?= csrf() ?>
    <?php if (isset($error)): ?><p class="alert alert-danger"><?= e($error) ?></p>
    <?php elseif (isset($_GET['registered'])): ?><p class="alert alert-success">Account created. Please log in.</p><?php endif ?>
    <label>Email<input class="form-control" type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password<input class="form-control" type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn btn-green">Log in</button>
    <a class="ms-2" href="register.php">Create account</a>
  </form>
</main>
<?php require 'includes/footer.php'; ?>
