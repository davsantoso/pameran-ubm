<?php
$users = $pdo->query(
    'SELECT u.id, u.name, u.email, u.role_id, u.created_at, COUNT(a.id) AS artworks
     FROM users u LEFT JOIN artworks a ON a.student_id = u.id GROUP BY u.id ORDER BY u.id'
)->fetchAll();
?>
      <div class="card">
        <h2>Pengguna (<?= count($users) ?>)</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Karya</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($users as $u): $self = (int) $u['id'] === $user['id']; ?>
              <tr>
                <td><?= e($u['name']) ?><?= $self ? ' <small>(Anda)</small>' : '' ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= (int) $u['artworks'] ?></td>
                <td>
                  <form method="post" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="user_role">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <select name="role_id" aria-label="Role" onchange="this.form.submit()"<?= $self ? ' disabled' : '' ?>>
                      <?php foreach ($roles as $rid => $rname): ?>
                      <option value="<?= $rid ?>"<?= (int) $rid === (int) $u['role_id'] ? ' selected' : '' ?>><?= e(ucfirst($rname)) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <?php if (!$self): ?>
                  <form method="post" onsubmit="return confirm('Hapus pengguna ini beserta semua karyanya?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="user_delete">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <button class="danger">Hapus</button>
                  </form>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
