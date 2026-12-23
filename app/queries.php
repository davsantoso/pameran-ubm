<?php
// Query baca yang dipakai lebih dari satu halaman publik.

// Semua pameran, terbaru dulu, dengan gambar karya pertamanya sebagai sampul.
function fetch_exhibitions(PDO $pdo): array
{
    return $pdo->query(
        'SELECT e.*,
            (SELECT a.image_path FROM exhibition_items ei JOIN artworks a ON a.id = ei.artwork_id
             WHERE ei.exhibition_id = e.id ORDER BY ei.id LIMIT 1) AS cover
         FROM exhibitions e ORDER BY e.date DESC'
    )->fetchAll();
}

// Karya diterima, opsional dibatasi pada satu pameran.
function fetch_accepted_artworks(PDO $pdo, ?int $exhibitionId = null): array
{
    $sql = 'SELECT a.*, t.name AS topic FROM artworks a JOIN topics t ON t.id = a.topic_id';
    if ($exhibitionId) {
        $stmt = $pdo->prepare($sql . ' JOIN exhibition_items ei ON ei.artwork_id = a.id
            WHERE a.status = \'accepted\' AND ei.exhibition_id = ? ORDER BY ei.id');
        $stmt->execute([$exhibitionId]);
        return $stmt->fetchAll();
    }
    return $pdo->query($sql . ' WHERE a.status = \'accepted\' ORDER BY a.created_at DESC, a.id DESC')->fetchAll();
}
