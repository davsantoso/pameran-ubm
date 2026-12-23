<?php
$artworks = $pdo->query(
    'SELECT a.id, a.title, a.creator_name, a.image_path, a.status, a.avg_score, t.name AS topic
     FROM artworks a JOIN topics t ON t.id = a.topic_id ORDER BY a.created_at DESC, a.id DESC'
)->fetchAll();
?>
      <div class="card">
        <h2>Semua Karya (<?= count($artworks) ?>)</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th></th><th>Judul</th><th>Kreator</th><th>Topik</th><th>Nilai</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($artworks as $a): ?>
              <tr>
                <td><img class="thumb" src="<?= e($a['image_path']) ?>" alt=""></td>
                <td><?= e($a['title']) ?></td>
                <td><?= e($a['creator_name']) ?></td>
                <td><?= e($a['topic']) ?></td>
                <td><?= $a['avg_score'] !== null ? e($a['avg_score']) : '–' ?></td>
                <td>
                  <form method="post" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="artwork_status">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <select name="status" aria-label="Status" onchange="this.form.submit()">
                      <?php foreach ($statuses as $s): ?>
                      <option value="<?= $s ?>"<?= $s === $a['status'] ? ' selected' : '' ?>><?= status_label($s) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <form method="post" onsubmit="return confirm('Hapus karya ini permanen?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="artwork_delete">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button class="danger">Hapus</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
