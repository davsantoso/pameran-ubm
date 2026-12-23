<?php
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/curation.php';
$user = guard([ROLE_KURATOR]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $score = filter_var($_POST['score'] ?? '', FILTER_VALIDATE_FLOAT);
    try {
        if ($score === false) {
            throw new InvalidArgumentException('Nilai harus berupa angka.');
        }
        $status = submit_score($pdo, (int) ($_POST['artwork_id'] ?? 0), $user['id'], $score, trim($_POST['notes'] ?? ''));
        flash('Nilai tersimpan. Karya ' . ($status === 'accepted' ? 'DITERIMA' : 'DITOLAK') . ' berdasarkan threshold topik.');
    } catch (InvalidArgumentException $e) {
        flash($e->getMessage(), 'error');
    }
    redirect('curate.php');
}

$pending = $pdo->prepare(
    "SELECT a.*, t.name AS topic, COALESCE(th.score_threshold, ?) AS threshold, u.name AS student
     FROM artworks a
     JOIN topics t ON t.id = a.topic_id
     JOIN users u ON u.id = a.student_id
     LEFT JOIN thresholds th ON th.topic_id = a.topic_id
     WHERE a.status = 'pending'
       AND NOT EXISTS (SELECT 1 FROM curation_scores cs WHERE cs.artwork_id = a.id AND cs.curator_id = ?)
     ORDER BY a.created_at, a.id"
);
$pending->execute([DEFAULT_THRESHOLD, $user['id']]);
$pending = $pending->fetchAll();

$history = $pdo->prepare(
    'SELECT cs.score, cs.notes, cs.created_at, a.title, a.status
     FROM curation_scores cs JOIN artworks a ON a.id = cs.artwork_id
     WHERE cs.curator_id = ? ORDER BY cs.created_at DESC, cs.id DESC LIMIT 20'
);
$history->execute([$user['id']]);
$history = $history->fetchAll();

$pageTitle = 'Kurasi Karya';
$styles = ['style_app.css'];
require __DIR__ . '/../app/partials/header.php';
?>
    <main class="app">
      <h1>Kurasi Karya</h1>
      <p class="lead">Beri nilai 0–100. Karya otomatis diterima jika rata-rata nilainya mencapai threshold topik.</p>

      <?php if (!$pending): ?>
      <div class="card"><p class="empty">Tidak ada karya yang menunggu penilaian Anda.</p></div>
      <?php endif; ?>

      <div class="curate-grid">
        <?php foreach ($pending as $a): ?>
        <div class="card curate-card">
          <img src="<?= e($a['image_path']) ?>" alt="<?= e($a['title']) ?>">
          <h2><?= e($a['title']) ?></h2>
          <p class="meta"><?= e($a['topic']) ?> · oleh <?= e($a['creator_name']) ?> · threshold <?= e($a['threshold']) ?></p>
          <p><?= nl2br(e($a['description'])) ?></p>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="artwork_id" value="<?= $a['id'] ?>">
            <div class="field">
              <label for="score-<?= $a['id'] ?>">Nilai</label>
              <input id="score-<?= $a['id'] ?>" type="number" name="score" min="0" max="100" step="0.5" required>
            </div>
            <div class="field">
              <label for="notes-<?= $a['id'] ?>">Catatan (opsional)</label>
              <textarea id="notes-<?= $a['id'] ?>" name="notes" rows="2" maxlength="1000"></textarea>
            </div>
            <button type="submit">Kirim Nilai</button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="card">
        <h2>Riwayat Penilaian Saya</h2>
        <?php if (!$history): ?>
        <p class="empty">Belum ada penilaian.</p>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Karya</th><th>Nilai</th><th>Catatan</th><th>Status karya</th></tr></thead>
            <tbody>
              <?php foreach ($history as $h): ?>
              <tr>
                <td><?= e($h['title']) ?></td>
                <td><?= e($h['score']) ?></td>
                <td><?= e($h['notes'] ?? '–') ?></td>
                <td><span class="badge <?= e($h['status']) ?>"><?= status_label($h['status']) ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </main>

<?php require __DIR__ . '/../app/partials/footer.php'; ?>
