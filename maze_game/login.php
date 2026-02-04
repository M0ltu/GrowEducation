<?php
// Memulai session
session_start();

// Include file koneksi database
require_once 'db.php';

// Set header JSON
header("Content-Type: application/json; charset=UTF-8");

// Hanya izinkan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Metode permintaan tidak diizinkan.']);
    exit();
}

// Ambil data JSON dari body request
 $data = json_decode(file_get_contents("php://input"), true);

 $response = ['success' => false, 'message' => 'Username atau password salah.'];

if (isset($data['username']) && isset($data['password'])) {
    $username = $data['username'];
    $password = $data['password'];

    try {
        // --- MODIFIKASI: Ambil juga kolom 'role' ---
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Periksa apakah user ditemukan dan password cocok
        if ($user && password_verify($password, $user['password'])) {
            // Jika berhasil, set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            // --- MODIFIKASI: Simpan role ke session ---
            $_SESSION['role'] = $user['role'];
            
            $response['success'] = true;
            $response['message'] = 'Login berhasil!';
            http_response_code(200); // OK
        }
    } catch (\PDOException $e) {
        http_response_code(500);
        $response['message'] = "Terjadi kesalahan pada server.";
        error_log($e->getMessage());
    }
}

// Kirim respons JSON kembali ke JavaScript
echo json_encode($response);
?>