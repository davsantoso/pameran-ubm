<?php
// Butuh: $pageTitle (string), $active (nama file menu yang aktif), $styles (daftar file CSS tambahan)
$user = current_user();
$menu = ['index.php' => 'Beranda', 'visit.php' => 'Visit', 'collections.php' => 'Collections', 'learn.php' => 'Learn', 'about.php' => 'About Us'];
$flash = flash();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?> — Pameran UBM</title>
    <link rel="stylesheet" href="assets/style.css" />
    <?php foreach ($styles ?? [] as $css): ?>
    <link rel="stylesheet" href="assets/<?= e($css) ?>" />
    <?php endforeach; ?>
    <script src="https://unpkg.com/feather-icons"></script>
  </head>
  <body>
    <header>
      <div class="logo">
        <a href="index.php"><img src="assets/images/banner_ubm.png" alt="UBM Logo" /></a>
      </div>

      <nav>
        <ul>
          <?php foreach ($menu as $file => $label): ?>
          <li><a href="<?= $file ?>"<?= ($active ?? '') === $file ? ' class="active"' : '' ?>><?= $label ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="btn">
        <?php if ($user): ?>
        <span class="hello">Halo, <?= e($user['name']) ?></span>
        <a href="<?= dashboard_url($user['role_id']) ?>" class="btn-link">Dashboard</a>
        <a href="logout.php" class="btn-link">Logout</a>
        <?php else: ?>
        <a href="login.php" class="btn-link">Log In</a>
        <a href="register.php" class="btn-link">Register</a>
        <?php endif; ?>
      </div>
    </header>

    <?php if ($flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
