<?php
// Memulai session
session_start();

// Include file koneksi database
require_once 'db.php';

// Set header JSON
header("Content-Type: application/json; charset=UTF-8");

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['message' => 'Anda harus login untuk menyimpan skor.']);
    exit();
}

// Hanya izinkan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Metode permintaan tidak diizinkan.']);
    exit();
}

// Ambil data JSON dari body request
 $data = json_decode(file_get_contents("php://input"), true);

// Validasi input
if (!isset($data['score']) || !is_numeric($data['score'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Data skor tidak valid.']);
    exit();
}

 $userId = $_SESSION['user_id'];
 $score = (int)$data['score'];

try {
    // Siapkan query untuk menyimpan skor
    $stmt = $pdo->prepare("INSERT INTO leaderboard (user_id, score) VALUES (?, ?)");
    $stmt->execute([$userId, $score]);

    echo json_encode(['success' => true, 'message' => 'Skor berhasil disimpan!']);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Gagal menyimpan skor.']);
    error_log($e->getMessage());
}
?>