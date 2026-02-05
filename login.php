<?php
session_start();

// KONEKSI DATABASE
$host = 'localhost';
$dbname = 'groweducation';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // input tetap ada, tapi nggak dipakai

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        // Ambil user berdasarkan username saja
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Login berhasil tanpa validasi password
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role']; // 'murid' atau 'guru'
            $_SESSION['kelas'] = $user['kelas'] ?? '';

            // Redirect sesuai role
            if ($user['role'] === 'guru') {
                header('Location: guru/dashboard.php');
            } else {
                header('Location: siswa/dashboard.php');
            }
            exit;
        } else {
            $error = 'Username tidak ditemukan!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login | GrowEducation</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --secondary: #6BA4B8; --light: #D8E6ED; --dark: #2F3E46; --primary: #A7C7D9; --hover: #4D869C;
}
* { box-sizing: border-box; margin:0; padding:0; }
body { font-family: "Poppins", Arial, sans-serif; background: linear-gradient(135deg, var(--primary), var(--light)); height: 100vh; display:flex; align-items:center; justify-content:center; }
.login-container { background:white; padding:40px 30px; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.15); width:100%; max-width:380px; text-align:center; }
.login-logo { width:120px; margin-bottom:20px; }
h2 { margin-bottom: 8px; color: var(--dark); }
p.subtitle { color: #666; margin-bottom: 30px; font-size: 0.95rem; }
.form-group { margin-bottom: 20px; text-align: left; }
label { display:block; margin-bottom:6px; font-weight:500; color: var(--dark); }
input[type="text"], input[type="password"] { width:100%; padding:12px 14px; border:1px solid #ccc; border-radius:8px; font-size:1rem; transition:border 0.2s; }
input:focus { outline:none; border-color: var(--secondary); box-shadow:0 0 0 3px rgba(107,164,184,0.2); }
.login-btn { width:100%; padding:12px; background: var(--secondary); color:white; border:none; border-radius:8px; font-size:1.1rem; font-weight:600; cursor:pointer; transition:0.3s; }
.login-btn:hover { background: var(--hover); }
.error { color:#e74c3c; font-size:0.9rem; margin-top:10px; }
</style>
</head>
<body>

<div class="login-container">
    <img src="LOGIN-removebg-preview.png" alt="Logo" class="login-logo">
    <h2>Selamat Datang Kembali!</h2>
    <p class="subtitle">Sistem Pembelajaran GrowEducation</p>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="login-btn">Masuk</button>
    </form>
</div>

</body>
</html>
