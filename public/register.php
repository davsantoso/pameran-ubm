<?php
require __DIR__ . '/../app/auth.php';

if ($user = current_user()) {
    redirect(dashboard_url($user['role_id']));
}

$error = null;
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Nama wajib diisi (maksimal 100 karakter).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== ($_POST['password_confirm'] ?? '')) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (!register($name, $email, $password)) {
        $error = 'Email sudah terdaftar.';
    } else {
        flash('Akun berhasil dibuat. Silakan log in.');
        redirect('login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — Pameran UBM</title>
  <link rel="stylesheet" href="assets/style_register.css">
</head>
<body>
  <div class="register-container">
    <a href="index.php"><img src="assets/images/logo_ubm.png" alt="UBM" class="auth-logo"></a>
    <h2>Daftar Akun Mahasiswa</h2>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="name">Nama lengkap</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required autofocus>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="120" required>
      </div>
      <div class="form-group">
        <label for="password">Password (min. 8 karakter)</label>
        <input type="password" id="password" name="password" minlength="8" required>
      </div>
      <div class="form-group">
        <label for="password_confirm">Ulangi password</label>
        <input type="password" id="password_confirm" name="password_confirm" minlength="8" required>
      </div>
      <button type="submit">Daftar</button>
    </form>
    <p class="switch">Sudah punya akun? <a href="login.php">Log in</a></p>
  </div>
</body>
</html>
