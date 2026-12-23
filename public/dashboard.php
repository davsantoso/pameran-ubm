<?php
require __DIR__ . '/../app/auth.php';
$user = guard([ROLE_MAHASISWA]);

// Karya milik mahasiswa ini yang masih boleh diubah (status pending), atau null.
function own_pending_artwork(PDO $pdo, int $id, int $studentId): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM artworks WHERE id = ? AND student_id = ? AND status = 'pending'");
    $stmt->execute([$id, $studentId]);
    return $stmt->fetch() ?: null;
}

$topics = $pdo->query('SELECT id, name FROM topics ORDER BY name')->fetchAll();
$errors = [];
$form = ['id' => 0, 'title' => '', 'topic_id' => '', 'creator_name' => $user['name'], 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        flash('Ukuran gambar maksimal 2 MB.', 'error');
        redirect('dashboard.php');
    }
    csrf_verify();
    $action = $_POST['action'] ?? '';

    if ($action === 'withdraw') {
        $art = own_pending_artwork($pdo, (int) $_POST['id'], $user['id']);
        if ($art) {
            $pdo->prepare("UPDATE artworks SET status = 'withdrawn' WHERE id = ?")->execute([$art['id']]);
            flash('Karya "' . $art['title'] . '" ditarik.');
        }
        redirect('dashboard.php');
    }

    if ($action === 'save') {
        $form = [
            'id' => (int) ($_POST['id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'topic_id' => (int) ($_POST['topic_id'] ?? 0),
            'creator_name' => trim($_POST['creator_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        $existing = $form['id'] ? own_pending_artwork($pdo, $form['id'], $user['id']) : null;
        if ($form['id'] && !$existing) {
            flash('Karya ini sudah dinilai sehingga tidak bisa diubah.', 'error');
            redirect('dashboard.php');
        }

        if ($form['title'] === '' || mb_strlen($form['title']) > 200) $errors[] = 'Judul wajib diisi (maksimal 200 karakter).';
        if (!in_array($form['topic_id'], array_map('intval', array_column($topics, 'id')), true)) $errors[] = 'Pilih topik.';
        if ($form['creator_name'] === '' || mb_strlen($form['creator_name']) > 120) $errors[] = 'Nama kreator wajib diisi (maksimal 120 karakter).';
        if (mb_strlen($form['description']) > 2000) $errors[] = 'Deskripsi maksimal 2000 karakter.';

        $hasFile = ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if (!$errors && ($hasFile || !$existing)) {
            try {
                $image = save_upload($_FILES['image'] ?? []);
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }

        if (!$errors) {
            $params = [$form['title'], $form['topic_id'], $form['creator_name'], $form['description']];
            if ($existing) {
                $pdo->prepare('UPDATE artworks SET title = ?, topic_id = ?, creator_name = ?, description = ?, image_path = ? WHERE id = ?')
                    ->execute([...$params, $image ?? $existing['image_path'], $existing['id']]);
                if (isset($image)) delete_upload($existing['image_path']);
                flash('Perubahan karya disimpan.');
            } else {
                $pdo->prepare("INSERT INTO artworks (title, topic_id, creator_name, description, image_path, student_id, is_submitted, status) VALUES (?, ?, ?, ?, ?, ?, 1, 'pending')")
                    ->execute([...$params, $image, $user['id']]);
                flash('Karya terkirim dan menunggu penilaian kurator.');
            }
            redirect('dashboard.php');
        }
    }
} elseif (isset($_GET['edit'])) {
    $art = own_pending_artwork($pdo, (int) $_GET['edit'], $user['id']);
    if ($art) {
        $form = array_intersect_key($art, $form);
    }
}

$stmt = $pdo->prepare('SELECT a.*, t.name AS topic FROM artworks a JOIN topics t ON t.id = a.topic_id WHERE a.student_id = ? ORDER BY a.created_at DESC, a.id DESC');
$stmt->execute([$user['id']]);
$artworks = $stmt->fetchAll();

$pageTitle = 'Dashboard Mahasiswa';
$styles = ['style_app.css'];
require __DIR__ . '/../app/partials/header.php';
?>
    <main class="app">
      <h1>Karya Saya</h1>
      <p class="lead">Unggah karya untuk dinilai kurator. Karya yang lolos akan tampil di halaman Collections.</p>

      <div class="card" id="form">
        <h2><?= $form['id'] ? 'Edit Karya' : 'Unggah Karya Baru' ?></h2>
        <?php foreach ($errors as $err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endforeach; ?>
        <form method="post" enctype="multipart/form-data" class="form-grid">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
          <input type="hidden" name="MAX_FILE_SIZE" value="<?= UPLOAD_MAX_BYTES ?>">
          <div class="field">
            <label for="title">Judul</label>
            <input id="title" name="title" value="<?= e($form['title']) ?>" maxlength="200" required>
          </div>
          <div class="field">
            <label for="topic_id">Topik</label>
            <select id="topic_id" name="topic_id" required>
              <option value="">— pilih topik —</option>
              <?php foreach ($topics as $t): ?>
              <option value="<?= $t['id'] ?>"<?= (int) $form['topic_id'] === (int) $t['id'] ? ' selected' : '' ?>><?= e($t['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="creator_name">Nama kreator</label>
            <input id="creator_name" name="creator_name" value="<?= e($form['creator_name']) ?>" maxlength="120" required>
          </div>
          <div class="field">
            <label for="image">Gambar karya</label>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"<?= $form['id'] ? '' : ' required' ?>>
            <small>JPG, PNG, atau WEBP, maksimal 2 MB.<?= $form['id'] ? ' Kosongkan jika tidak diganti.' : '' ?></small>
          </div>
          <div class="field full">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4" maxlength="2000"><?= e($form['description']) ?></textarea>
          </div>
          <div class="full">
            <button type="submit"><?= $form['id'] ? 'Simpan Perubahan' : 'Kirim Karya' ?></button>
            <?php if ($form['id']): ?><a href="dashboard.php" class="button secondary">Batal</a><?php endif; ?>
          </div>
        </form>
      </div>

      <div class="card">
        <h2>Riwayat Karya</h2>
        <?php if (!$artworks): ?>
        <p class="empty">Belum ada karya. Unggah karya pertamamu di atas.</p>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th></th><th>Judul</th><th>Topik</th><th>Status</th><th>Nilai</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($artworks as $a): ?>
              <tr>
                <td><img class="thumb" src="<?= e($a['image_path']) ?>" alt=""></td>
                <td><?= e($a['title']) ?></td>
                <td><?= e($a['topic']) ?></td>
                <td><span class="badge <?= e($a['status']) ?>"><?= status_label($a['status']) ?></span></td>
                <td><?= $a['avg_score'] !== null ? e($a['avg_score']) : '–' ?></td>
                <td>
                  <?php if ($a['status'] === 'pending'): ?>
                  <span class="inline">
                    <a class="button secondary" href="dashboard.php?edit=<?= $a['id'] ?>#form">Edit</a>
                    <form method="post" onsubmit="return confirm('Tarik karya ini dari kurasi?')">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="withdraw">
                      <input type="hidden" name="id" value="<?= $a['id'] ?>">
                      <button class="danger">Tarik</button>
                    </form>
                  </span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </main>

<?php require __DIR__ . '/../app/partials/footer.php'; ?>
