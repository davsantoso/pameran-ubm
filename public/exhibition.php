<?php
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/queries.php';

$stmt = $pdo->prepare('SELECT * FROM exhibitions WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$ex = $stmt->fetch();
if (!$ex) {
    http_response_code(404);
    exit('Pameran tidak ditemukan. <a href="visit.php">Kembali</a>');
}
$artworks = fetch_accepted_artworks($pdo, (int) $ex['id']);

$pageTitle = $ex['title'];
$active = 'visit.php';
$styles = ['style_collections.css', 'style_app.css'];
$scripts = [];
require __DIR__ . '/../app/partials/header.php';
?>
    <section class="collections-section">
      <p class="back"><a href="visit.php">&larr; Semua pameran</a></p>
      <h2 class="ee-title"><?= e($ex['title']) ?></h2>
      <p class="ex-detail-meta">
        <i data-feather="calendar"></i> <?= e(format_date_range($ex['date'], $ex['end_date'])) ?>
        &nbsp;·&nbsp; <i data-feather="map-pin"></i> <?= e($ex['location']) ?>
      </p>
      <?php if ($ex['description']): ?>
      <p class="ex-detail-desc"><?= nl2br(e($ex['description'])) ?></p>
      <?php endif; ?>

      <div class="collections">
        <?php foreach ($artworks as $art): ?>
<?php require __DIR__ . '/../app/partials/artwork_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php if (!$artworks): ?>
      <p class="empty">Karya untuk pameran ini belum dipilih.</p>
      <?php endif; ?>
    </section>

<?php require __DIR__ . '/../app/partials/footer.php'; ?>
