<?php
// Aturan kurasi: satu ronde, status karya diputuskan dari rata-rata nilai dibanding threshold topiknya.

const DEFAULT_THRESHOLD = 70.0;

/**
 * Simpan nilai kurator, hitung ulang rata-rata, dan perbarui status karya.
 * Mengembalikan status baru ('accepted' atau 'rejected').
 * Melempar InvalidArgumentException untuk nilai di luar 0–100, karya yang tidak pending,
 * atau kurator yang sudah menilai karya ini.
 */
function submit_score(PDO $pdo, int $artworkId, int $curatorId, float $score, ?string $notes): string
{
    if ($score < 0 || $score > 100) {
        throw new InvalidArgumentException('Nilai harus di antara 0 dan 100.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'SELECT a.status, COALESCE(t.score_threshold, ?) AS threshold
             FROM artworks a LEFT JOIN thresholds t ON t.topic_id = a.topic_id
             WHERE a.id = ? FOR UPDATE'
        );
        $stmt->execute([DEFAULT_THRESHOLD, $artworkId]);
        $art = $stmt->fetch();
        if (!$art || $art['status'] !== 'pending') {
            throw new InvalidArgumentException('Karya ini tidak sedang menunggu penilaian.');
        }

        $stmt = $pdo->prepare('SELECT 1 FROM curation_scores WHERE artwork_id = ? AND curator_id = ? AND round_num = 1');
        $stmt->execute([$artworkId, $curatorId]);
        if ($stmt->fetch()) {
            throw new InvalidArgumentException('Anda sudah menilai karya ini.');
        }

        $pdo->prepare('INSERT INTO curation_scores (artwork_id, curator_id, round_num, score, notes, is_submitted) VALUES (?, ?, 1, ?, ?, 1)')
            ->execute([$artworkId, $curatorId, $score, $notes ?: null]);

        $stmt = $pdo->prepare('SELECT AVG(score) FROM curation_scores WHERE artwork_id = ? AND round_num = 1');
        $stmt->execute([$artworkId]);
        $avg = (float) $stmt->fetchColumn();
        $status = $avg >= (float) $art['threshold'] ? 'accepted' : 'rejected';

        $pdo->prepare('UPDATE artworks SET avg_score = ?, status = ? WHERE id = ?')->execute([$avg, $status, $artworkId]);
        $pdo->commit();
        return $status;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
