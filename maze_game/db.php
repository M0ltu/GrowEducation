<?php
// db.php
// --- KONFIGURASI DATABASE ---
// Sesuaikan dengan pengaturan database Anda
 $host = 'localhost';
 $dbname = 'maze_game_db';
 $user = 'root'; // Ganti dengan user database Anda
 $pass = ''; // Ganti dengan password database Anda

 $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

 $options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// --- CEK EKSTENSI MYSQL ---
if (!extension_loaded('pdo_mysql')) {
    // Jika ekstensi tidak aktif, hentikan skrip dan beri pesan yang jelas
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Fatal Error: Ekstensi PDO MySQL untuk PHP tidak aktif. Silakan aktifkan di php.ini (extension=pdo_mysql).'
    ]);
    exit();
}

// --- KONEKSI DATABASE ---
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Hentikan skrip dan beri pesan error yang detail
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Fatal Error: Koneksi ke database gagal. Periksa kredensial host, dbname, user, dan password di file db.php. Detail: ' . $e->getMessage()
    ]);
    exit();
}
?>