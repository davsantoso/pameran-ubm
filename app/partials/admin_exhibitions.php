<?php
$exhibitions = $pdo->query(
    'SELECT e.*, COUNT(ei.id) AS items FROM exhibitions e LEFT JOIN exhibition_items ei ON ei.exhibition_id = e.id
     GROUP BY e.id ORDER BY e.date DESC'
)->fetchAll();
$accepted = $pdo->query("SELECT id, title, creator_name FROM artworks WHERE status = 'accepted' ORDER BY title")->fetchAll();

$edit = ['id' => 0, 'title' => '', 'date' => '', 'end_date' => '', 'location' => '', 'description' => ''];
$selected = [];
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM exhibitions WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    if ($row = $stmt->fetch()) {
        $edit = $row;
        $stmt = $pdo->prepare('SELECT artwork_id FROM exhibition_items WHERE exhibition_id = ?');
        $stmt->execute([$row['id']]);
        $selected = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }
}
?>
      <div class="card" id="form">
        <h2><?= $edit['id'] ? 'Edit Pameran' : 'Buat Pameran Baru' ?></h2>
        <form method="post" action="admin.php?tab=exhibitions" class="form-grid">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="exhibition_save">
          <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
          <div class="field full">
            <label for="ex-title">Judul</label>
            <input id="ex-title" name="title" value="<?= e($edit['title']) ?>" maxlength="200" required>
          </div>
          <div class="field">
            <label for="ex-date">Tanggal mulai</label>
            <input id="ex-date" type="date" name="date" value="<?= e($edit['date']) ?>" required>
          </div>
          <div class="field">
            <label for="ex-end">Tanggal selesai</label>
            <input id="ex-end" type="date" name="end_date" value="<?= e($edit['end_date']) ?>" required>
          </div>
          <div class="field full">
            <label for="ex-location">Lokasi</label>
            <input id="ex-location" name="location" value="<?= e($edit['location']) ?>" maxlength="200" required>
          </div>
          <div class="field full">
            <label for="ex-desc">Deskripsi</label>
            <textarea id="ex-desc" name="description" rows="3"><?= e($edit['description']) ?></textarea>
          </div>
          <fieldset class="field full">
            <label>Karya yang dipajang (hanya karya berstatus diterima)</label>
            <div class="checklist">
              <?php foreach ($accepted as $a): ?>
              <label><input type="checkbox" name="artworks[]" value="<?= $a['id'] ?>"<?= in_array((int) $a['id'], $selected, true) ? ' checked' : '' ?>> <?= e($a['title']) ?> <small>— <?= e($a['creator_name']) ?></small></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="full">
            <button type="submit"><?= $edit['id'] ? 'Simpan Perubahan' : 'Buat Pameran' ?></button>
            <?php if ($edit['id']): ?><a href="admin.php?tab=exhibitions" class="button secondary">Batal</a><?php endif; ?>
          </div>
        </form>
      </div>

      <div class="card">
        <h2>Daftar Pameran</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Karya</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($exhibitions as $ex): ?>
              <tr>
                <td><a href="exhibition.php?id=<?= $ex['id'] ?>"><?= e($ex['title']) ?></a></td>
                <td><?= e(format_date_range($ex['date'], $ex['end_date'])) ?></td>
                <td><?= e($ex['location']) ?></td>
                <td><?= (int) $ex['items'] ?></td>
                <td>
                  <span class="inline">
                    <a class="button secondary" href="admin.php?tab=exhibitions&amp;edit=<?= $ex['id'] ?>#form">Edit</a>
                    <form method="post" onsubmit="return confirm('Hapus pameran ini?')">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="exhibition_delete">
                      <input type="hidden" name="id" value="<?= $ex['id'] ?>">
                      <button class="danger">Hapus</button>
                    </form>
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
