<?php
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/curation.php';
$user = guard([ROLE_ADMIN]);

$tabs = ['artworks' => 'Karya', 'users' => 'Pengguna & Role', 'topics' => 'Topik & Threshold', 'exhibitions' => 'Pameran'];
$tab = isset($tabs[$_GET['tab'] ?? '']) ? $_GET['tab'] : 'artworks';
$statuses = ['pending', 'accepted', 'rejected', 'withdrawn'];
$roles = $pdo->query('SELECT id, name FROM roles ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int) ($_POST['id'] ?? 0);

    switch ($_POST['action'] ?? '') {
        case 'artwork_status':
            if (in_array($_POST['status'] ?? '', $statuses, true)) {
                $pdo->prepare('UPDATE artworks SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
                flash('Status karya diperbarui.');
            }
            break;

        case 'artwork_delete':
            $stmt = $pdo->prepare('SELECT image_path FROM artworks WHERE id = ?');
            $stmt->execute([$id]);
            $pdo->prepare('DELETE FROM artworks WHERE id = ?')->execute([$id]);
            delete_upload($stmt->fetchColumn() ?: null);
            flash('Karya dihapus.');
            break;

        case 'user_role':
            if ($id === $user['id']) {
                flash('Anda tidak bisa mengubah role akun sendiri.', 'error');
            } elseif (isset($roles[(int) ($_POST['role_id'] ?? 0)])) {
                $pdo->prepare('UPDATE users SET role_id = ? WHERE id = ?')->execute([(int) $_POST['role_id'], $id]);
                flash('Role pengguna diperbarui.');
            }
            break;

        case 'user_delete':
            if ($id === $user['id']) {
                flash('Anda tidak bisa menghapus akun sendiri.', 'error');
                break;
            }
            $stmt = $pdo->prepare('SELECT image_path FROM artworks WHERE student_id = ?');
            $stmt->execute([$id]);
            $images = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]); // karya & nilai ikut terhapus (ON DELETE CASCADE)
            array_map('delete_upload', $images);
            flash('Pengguna dihapus beserta karyanya.');
            break;

        case 'topic_save':
            $name = trim($_POST['name'] ?? '');
            $threshold = filter_var($_POST['threshold'] ?? '', FILTER_VALIDATE_FLOAT);
            if ($name === '' || mb_strlen($name) > 100 || $threshold === false || $threshold < 0 || $threshold > 100) {
                flash('Nama topik wajib diisi dan threshold harus 0–100.', 'error');
                break;
            }
            $desc = trim($_POST['description'] ?? '') ?: null;
            if ($id) {
                $pdo->prepare('UPDATE topics SET name = ?, description = ? WHERE id = ?')->execute([$name, $desc, $id]);
            } else {
                $pdo->prepare('INSERT INTO topics (name, description) VALUES (?, ?)')->execute([$name, $desc]);
                $id = (int) $pdo->lastInsertId();
            }
            $pdo->prepare('REPLACE INTO thresholds (topic_id, score_threshold) VALUES (?, ?)')->execute([$id, $threshold]);
            flash('Topik disimpan.');
            break;

        case 'exhibition_save':
            $f = array_map('trim', array_intersect_key($_POST, array_flip(['title', 'date', 'end_date', 'location', 'description'])));
            $validDate = fn($d) => ($dt = DateTime::createFromFormat('Y-m-d', $d ?? '')) && $dt->format('Y-m-d') === $d;
            if (($f['title'] ?? '') === '' || ($f['location'] ?? '') === '' || !$validDate($f['date'] ?? null) || !$validDate($f['end_date'] ?? null) || $f['end_date'] < $f['date']) {
                flash('Judul, lokasi, dan tanggal wajib diisi; tanggal selesai tidak boleh sebelum tanggal mulai.', 'error');
                redirect('admin.php?tab=exhibitions' . ($id ? "&edit=$id" : ''));
            }
            $params = [$f['title'], $f['date'], $f['end_date'], $f['location'], ($f['description'] ?? '') ?: null];
            $pdo->beginTransaction();
            if ($id) {
                $pdo->prepare('UPDATE exhibitions SET title = ?, date = ?, end_date = ?, location = ?, description = ? WHERE id = ?')->execute([...$params, $id]);
                $pdo->prepare('DELETE FROM exhibition_items WHERE exhibition_id = ?')->execute([$id]);
            } else {
                $pdo->prepare('INSERT INTO exhibitions (title, date, end_date, location, description) VALUES (?, ?, ?, ?, ?)')->execute($params);
                $id = (int) $pdo->lastInsertId();
            }
            $add = $pdo->prepare("INSERT INTO exhibition_items (exhibition_id, artwork_id) SELECT ?, id FROM artworks WHERE id = ? AND status = 'accepted'");
            foreach (array_unique(array_map('intval', (array) ($_POST['artworks'] ?? []))) as $artId) {
                $add->execute([$id, $artId]);
            }
            $pdo->commit();
            flash('Pameran disimpan.');
            break;

        case 'exhibition_delete':
            $pdo->prepare('DELETE FROM exhibitions WHERE id = ?')->execute([$id]);
            flash('Pameran dihapus.');
            break;
    }
    redirect("admin.php?tab=$tab");
}

$pageTitle = 'Admin';
$styles = ['style_app.css'];
require __DIR__ . '/../app/partials/header.php';
?>
    <main class="app">
      <h1>Admin</h1>
      <p class="lead">Kelola karya, pengguna, topik, dan pameran.</p>

      <nav class="tabs">
        <?php foreach ($tabs as $key => $label): ?>
        <a class="tab<?= $key === $tab ? ' active' : '' ?>" href="admin.php?tab=<?= $key ?>"><?= $label ?></a>
        <?php endforeach; ?>
      </nav>

<?php require __DIR__ . "/../app/partials/admin_$tab.php"; ?>
    </main>

<?php require __DIR__ . '/../app/partials/footer.php'; ?>
