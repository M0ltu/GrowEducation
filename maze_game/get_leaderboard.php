<?php
// Include file koneksi database
require_once 'db.php';

// Set header JSON
header("Content-Type: application/json; charset=UTF-8");

try {
    // Query untuk mendapatkan 10 skor tertinggi dengan username
    $sql = "
        SELECT u.username, l.score 
        FROM leaderboard l
        JOIN users u ON l.user_id = u.id
        ORDER BY l.score DESC 
        LIMIT 10
    ";

    $stmt = $pdo->query($sql);
    $leaderboard = $stmt->fetchAll();

    echo json_encode($leaderboard);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Gagal mengambil data leaderboard.']);
    error_log($e->getMessage());
}
?>