<?php
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/queries.php';

$exhibitions = fetch_exhibitions($pdo);
$today = date('Y-m-d');
$ongoing = array_filter($exhibitions, fn($e) => $e['date'] <= $today && $e['end_date'] >= $today);
$upcoming = array_reverse(array_filter($exhibitions, fn($e) => $e['date'] > $today));
$past = array_filter($exhibitions, fn($e) => $e['end_date'] < $today);

$pageTitle = 'Visit Exhibitions';
$active = 'visit.php';
$styles = ['style_visit.css'];
$scripts = [];
require __DIR__ . '/../app/partials/header.php';
?>


    <!-- Exhibitions -->
    <section class="exhibitions-section">
      <h2 class="ee-title">Exhibitions</h2>

      <?php foreach (['Ongoing' => $ongoing, 'Upcoming' => $upcoming, 'Arsip' => $past] as $label => $list): ?>
      <?php if ($list): ?>
      <h3 class="sub-title"><?= $label ?></h3>
      <div class="exhibitions">
        <?php foreach ($list as $ex): ?>
<?php require __DIR__ . '/../app/partials/exhibition_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php endforeach; ?>
      <?php if (!$exhibitions): ?>
      <p class="empty">Belum ada pameran.</p>
      <?php endif; ?>
    </section>


<?php require __DIR__ . '/../app/partials/footer.php'; ?>
