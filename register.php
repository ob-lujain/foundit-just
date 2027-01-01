<?php
require 'includes/init.php';
if ($userId) redirect('my-reports.php');

$name = field('full_name');
$email = field('email');
$method = $isPost ? field('contact_method') : 'Email';
$phone = field('phone');
if ($isPost) {
    $password = $_POST['password'] ?? '';
    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter your full name (up to 100 characters).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Enter a valid email address.';
    } elseif (!is_string($password) || mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Use at least 8 characters and at most 72 bytes for your password.';
    } elseif ($password !== ($_POST['confirm'] ?? null)) {
        $error = 'Enter the same password twice.';
    } elseif (!in_array($method, ['Email', 'Phone'], true)) {
        $error = 'Choose Email or Phone.';
    } elseif (($method === 'Phone' || $phone !== '') && !preg_match('/^\+?[0-9]{8,15}$/D', $phone)) {
        $error = 'Enter 8 to 15 digits with an optional leading +.';
    } else {
        try {
            runQuery('INSERT INTO users (full_name,email,password_hash,contact_method,phone) VALUES (?,?,?,?,?)',
                [$name, $email, password_hash($password, PASSWORD_DEFAULT), $method, $phone ?: null]);
            redirect('login.php?registered=1');
        } catch (PDOException $ex) {
            if (($ex->errorInfo[1] ?? null) !== 1062) throw $ex;
            $error = 'This email is already registered.';
        }
    }
}
$title = 'Register';
require 'includes/header.php';
?>
<main class="container py-5 auth">
  <form method="post" class="box-card p-4">
    <h1 class="main-heading">Register</h1>
    <?= csrf() ?>
    <?php if (isset($error)): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif ?>
    <label>Full name<input class="form-control" name="full_name" maxlength="100" value="<?= e($name) ?>" required></label>
    <label>Email<input type="email" class="form-control" name="email" value="<?= e($email) ?>" required></label>
    <label>Password (at least 8 characters)<input type="password" class="form-control" name="password" minlength="8" autocomplete="new-password" required></label>
    <label>Confirm password<input type="password" class="form-control" name="confirm" autocomplete="new-password" required></label>
    <label>Preferred contact method
      <select class="form-select" name="contact_method" id="method">
        <option>Email</option><option <?= $method === 'Phone' ? 'selected' : '' ?>>Phone</option>
      </select>
    </label>
    <label>Phone number (required for Phone)
      <input class="form-control" type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="+962791234567" pattern="[+]?[0-9]{8,15}">
    </label>
    <p class="small text-muted">Signed-in users can see your preferred contact detail on active reports.</p>
    <button class="btn btn-green">Register</button>
    <a class="ms-2" href="login.php">Log in</a>
  </form>
</main>
<?php require 'includes/footer.php'; ?>
