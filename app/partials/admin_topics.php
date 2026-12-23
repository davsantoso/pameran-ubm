<?php
$topics = $pdo->query(
    'SELECT t.*, COALESCE(th.score_threshold, ' . DEFAULT_THRESHOLD . ') AS threshold
     FROM topics t LEFT JOIN thresholds th ON th.topic_id = t.id ORDER BY t.id'
)->fetchAll();
$topics[] = ['id' => 0, 'name' => '', 'description' => '', 'threshold' => 70];
?>
      <div class="card">
        <h2>Topik & Threshold Nilai</h2>
        <p class="lead">Karya diterima jika rata-rata nilai kurator ≥ threshold topiknya. Baris terakhir untuk menambah topik baru.</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Nama topik</th><th>Deskripsi</th><th>Threshold</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($topics as $t): $fid = 'topic-' . $t['id']; ?>
              <tr>
                <td class="field"><input form="<?= $fid ?>" name="name" value="<?= e($t['name']) ?>" maxlength="100" required aria-label="Nama topik" placeholder="Topik baru"></td>
                <td class="field"><input form="<?= $fid ?>" name="description" value="<?= e($t['description']) ?>" aria-label="Deskripsi"></td>
                <td class="field"><input form="<?= $fid ?>" type="number" name="threshold" value="<?= e($t['threshold']) ?>" min="0" max="100" step="0.5" required aria-label="Threshold"></td>
                <td>
                  <form method="post" id="<?= $fid ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="topic_save">
                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                    <button><?= $t['id'] ? 'Simpan' : 'Tambah' ?></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
