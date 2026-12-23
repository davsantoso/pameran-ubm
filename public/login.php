<?php
require __DIR__ . '/../app/auth.php';

if ($user = current_user()) {
    redirect(dashboard_url($user['role_id']));
}

$error = null;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim($_POST['email'] ?? '');
    if (login($email, $_POST['password'] ?? '')) {
        redirect(dashboard_url($_SESSION['role_id']));
    }
    $error = 'Email atau password salah.';
}
$flash = flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In — Pameran UBM</title>
  <link rel="stylesheet" href="assets/style_login.css">
</head>
<body>
  <div class="login-container">
    <a href="index.php"><img src="assets/images/logo_ubm.png" alt="UBM" class="auth-logo"></a>
    <h2>Log In</h2>
    <?php if ($flash): ?><div class="notice"><?= e($flash['message']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <label class="show-pass"><input type="checkbox" onclick="password.type = this.checked ? 'text' : 'password'"> Tampilkan password</label>
      </div>
      <button type="submit">Masuk</button>
    </form>
    <p class="switch">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</body>
</html>
