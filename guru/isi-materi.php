<?php
session_start();
if (!isset($_GET['id'])) {
    header("Location: kelola-materi.php");
    exit();
}

$id = (int)$_GET['id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT * FROM materi WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$materi) {
        die("Materi tidak ditemukan.");
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

$nama_guru = $_SESSION['nama'] ?? 'Guru';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($materi['judul']) ?> | GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--primary:#A7C7D9;--secondary:#6BA4B8;--hover:#4D869C;--dark:#2F3E46;--light:#D8E6ED;}
    body{font-family:'Poppins',sans-serif;background:var(--light);color:var(--dark);margin:0;padding:0;}
    header{background:var(--primary);padding:15px 20px;display:flex;justify-content:space-between;align-items:center;position:fixed;top:0;width:100%;z-index:1000;box-shadow:0 6px 20px rgba(0,0,0,0.12);}
    .logo img{height:135px;margin:-42px 0 -42px -10px;}
    .content{max-width:900px;margin:120px auto 100px;padding:40px;background:white;border-radius:20px;box-shadow:0 12px 40px rgba(0,0,0,0.12);}
    h1{font-size:2.6em;text-align:center;color:var(--dark);margin-bottom:20px;}
    .meta{text-align:center;color:#555;margin-bottom:40px;font-size:1.1em;}
    .konten{line-height:2;font-size:1.15em;}
    .konten p{margin:25px 0;}
    .konten img{max-width:100%;height:auto;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.15);margin:40px 0;display:block;}
    .konten iframe{width:100%;height:500px;border-radius:16px;box-shadow:0 12px 35px rgba(0,0,0,0.2);}
    .btn-kembali{display:inline-block;margin:40px auto 0;background:var(--secondary);color:white;padding:14px 40px;border-radius:50px;text-decoration:none;font-weight:600;}
    .btn-kembali:hover{background:var(--hover);}
  </style>
</head>
<body>

<header>
  <div class="logo"><img src="../assets/ExploreIpa.png" alt="Logo"></div>
  <div style="color:var(--dark);font-weight:600;">
    <?= htmlspecialchars($nama_guru) ?> | 
    <a href="kelola-materi.php" style="color:var(--dark);text-decoration:underline;">Kembali</a>
  </div>
</header>

<div class="content">
  <h1><?= htmlspecialchars($materi['judul']) ?></h1>
  <div class="meta">Bab <?= $materi['bab'] ?> • Urutan <?= $materi['urutan'] ?></div>
  
  <div class="konten">
    <?= $materi['konten'] ?>
  </div>

  <div style="text-align:center;">
    <a href="kelola-materi.php" class="btn-kembali">Kembali ke Daftar Materi</a>
  </div>
</div>

</body>
</html>