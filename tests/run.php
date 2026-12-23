<?php
// Tes sederhana tanpa framework. Butuh MySQL lokal (XAMPP) dengan user root tanpa password.
// Jalankan: php tests/run.php   — membuat database sementara `gallery_test` lalu menghapusnya.

const TEST_DB = 'gallery_test';

$failures = 0;
function check(string $name, bool $ok): void
{
    global $failures;
    echo ($ok ? '  ok   ' : '  FAIL ') . $name . PHP_EOL;
    if (!$ok) $failures++;
}
function throws(callable $fn, string $class = Throwable::class): bool
{
    try { $fn(); return false; } catch (Throwable $e) { return $e instanceof $class; }
}

// Siapkan database uji dari gallery_db.sql
$root = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$root->exec('DROP DATABASE IF EXISTS ' . TEST_DB);
$root->exec(str_replace('`gallery_db`', '`' . TEST_DB . '`', file_get_contents(__DIR__ . '/../gallery_db.sql')));
putenv('DB_NAME=' . TEST_DB);

require __DIR__ . '/../app/db_connect.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/curation.php';

echo "helpers\n";
check('e() meng-escape HTML', e('<script>"x"</script>') === '&lt;script&gt;&quot;x&quot;&lt;/script&gt;');
check('format_date_range', format_date_range('2026-12-01', '2027-02-28') === '1 Desember 2026 – 28 Februari 2027');
check('format_date_range satu hari', format_date_range('2026-12-01', '2026-12-01') === '1 Desember 2026');

echo "validate_upload\n";
$png = tempnam(sys_get_temp_dir(), 'png');
copy(__DIR__ . '/../public/assets/images/col1.png', $png);
check('PNG asli diterima', validate_upload(['error' => UPLOAD_ERR_OK, 'size' => filesize($png), 'tmp_name' => $png]) === 'png');
$fake = tempnam(sys_get_temp_dir(), 'php');
file_put_contents($fake, '<?php echo "hack"; ?>');
check('file PHP berekstensi gambar ditolak', throws(fn() => validate_upload(['error' => UPLOAD_ERR_OK, 'size' => 20, 'tmp_name' => $fake]), RuntimeException::class));
check('file > 2 MB ditolak', throws(fn() => validate_upload(['error' => UPLOAD_ERR_OK, 'size' => UPLOAD_MAX_BYTES + 1, 'tmp_name' => $png]), RuntimeException::class));
check('tanpa file ditolak', throws(fn() => validate_upload(['error' => UPLOAD_ERR_NO_FILE]), RuntimeException::class));
unlink($png); unlink($fake);

echo "submit_score\n";
$status = fn(int $id) => $pdo->query("SELECT status, avg_score FROM artworks WHERE id = $id")->fetch();
// Karya 12: topik DKV, threshold 80. Karya 11: topik Fotografi, threshold 75.
check('nilai >= threshold -> accepted', submit_score($pdo, 12, 2, 85, 'Bagus') === 'accepted');
check('avg_score tersimpan', (float) $status(12)['avg_score'] === 85.0);
check('nilai < threshold -> rejected', submit_score($pdo, 11, 2, 74.5, null) === 'rejected');
check('karya yang sudah diputuskan tidak bisa dinilai lagi', throws(fn() => submit_score($pdo, 12, 1, 90, null), InvalidArgumentException::class));
$pdo->exec("UPDATE artworks SET status = 'pending' WHERE id = 12");
check('kurator yang sama tidak bisa menilai dua kali', throws(fn() => submit_score($pdo, 12, 2, 90, null), InvalidArgumentException::class));
check('rata-rata dari dua kurator', submit_score($pdo, 12, 1, 70, null) === 'rejected' && (float) $status(12)['avg_score'] === 77.5);
check('nilai > 100 ditolak', throws(fn() => submit_score($pdo, 11, 1, 150, null), InvalidArgumentException::class));
check('karya tidak ada ditolak', throws(fn() => submit_score($pdo, 999, 2, 80, null), InvalidArgumentException::class));
check('transaksi tidak tertinggal terbuka', !$pdo->inTransaction());

$root->exec('DROP DATABASE ' . TEST_DB);
echo $failures ? "\n$failures tes gagal\n" : "\nSemua tes lulus\n";
exit($failures ? 1 : 0);
