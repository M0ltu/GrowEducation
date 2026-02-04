<?php
// submit_score.php
// --- MULAI SESI DAN HEADER ---
session_start();
header('Content-Type: application/json');
require_once 'db.php';

// --- CEK LOGIN ---
// Hanya user yang login yang bisa submit skor
if (!isset($_SESSION['user_id'])) {
    http_response_code(403); // Forbidden
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Anda harus login terlebih dahulu.']);
    exit();
}

// --- AMBIL DAN VALIDASI DATA ---
 $data = json_decode(file_get_contents('php://input'), true);
 $score = (int)($data['score'] ?? 0);
 $level = (int)($data['level'] ?? 0);

if ($score <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Skor tidak valid.']);
    exit();
}

// --- PROSES DATABASE ---
try {
    $stmt = $pdo->prepare("INSERT INTO leaderboard (user_id, score, level) VALUES (?, ?, ?)");
    if ($stmt->execute([$_SESSION['user_id'], $score, $level])) {
        echo json_encode(['success' => true, 'message' => 'Skor berhasil disimpan!']);
    } else {
        throw new \Exception('Gagal menyimpan skor.');
    }

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan database. Skor tidak tersimpan.',
        'error' => $e->getMessage()
    ]);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan server. Skor tidak tersimpan.',
        'error' => $e->getMessage()
    ]);
}
?>