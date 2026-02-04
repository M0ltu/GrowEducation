<?php
session_start();

// Cek login guru
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'guru') {
    die("<h2 style='color:red;text-align:center;margin-top:100px;'>Login sebagai GURU dulu!</h2>");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id < 1) {
    die("<h2 style='color:red;text-align:center;margin-top:100px;'>ID tidak valid!</h2>");
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Koneksi DB gagal: " . $e->getMessage());
}

// Ambil latihan
$latihan = $pdo->prepare("SELECT * FROM latihan_bab WHERE id = ?")->execute([$id]);
$latihan = $pdo->query("SELECT * FROM latihan_bab WHERE id = $id")->fetch();

if (!$latihan) {
    die("<h2 style='color:red;text-align:center;'>Latihan tidak ditemukan!</h2>");
}

// Ambil soal
$soal_list = $pdo->query("SELECT * FROM latihan_soal WHERE bab_id = $id ORDER BY urutan ASC, id ASC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Preview: <?= htmlspecialchars($latihan['judul']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    body{font-family:'Poppins',sans-serif;background:#f0f8ff;margin:0;padding:100px 20px 40px;color:#333;}
    header{background:#A7C7D9;position:fixed;top:0;left:0;right:0;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(0,0,0,0.1);}
    .logo img{height:120px;margin-top:-40px;}
    .badge{background:#e74c3c;color:white;padding:10px 20px;border-radius:30px;font-weight:bold;}
    .container{max-width:900px;margin:0 auto;background:white;padding:30px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.1);}
    h1{text-align:center;font-size:2.5em;margin:0 0 20px;background:linear-gradient(90deg,#6BA4B8,#4D869C);-webkit-background-clip:text;color:transparent;}
    .info{background:#f8f9fa;padding:20px;border-radius:10px;margin:20px 0;text-align:center;}
    .soal{margin:30px 0;background:#f9f9f9;padding:25px;border-radius:12px;position:relative;border-left:5px solid #6BA4B8;}
    .nomor{position:absolute;top:-15px;left:15px;background:#6BA4B8;color:white;width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;}
    .opsi{margin-top:20px;display:grid;grid-template-columns:1fr 1fr;gap:12px;}
    .opsi label{display:block;padding:15px;background:white;border-radius:10px;box-shadow:0 3px 10px rgba(0,0,0,0.1);transition:0.3s;}
    .benar{background:#d4edda !important;border:2px solid #27ae60 !important;color:#27ae60;font-weight:bold;}
    .footer{text-align:center;margin-top:50px;padding:20px;background:#A7C7D9;color:#2F3E46;border-radius:15px;font-weight:bold;}
    @media(max-width:768px){.opsi{grid-template-columns:1fr;}}
  </style>
</head>
<body>

<header>
  <div class="logo">
    <img src="../img/ExploreIpa.png" alt="Logo">
  </div>
  <div class="badge">PREVIEW GURU</div>
</header>

<div class="container">
  <h1><?= htmlspecialchars($latihan['judul']) ?></h1>
  
  <?php if (!empty($latihan['instruksi'])): ?>
    <div class="info"><?= nl2br(htmlspecialchars($latihan['instruksi'])) ?></div>
  <?php endif; ?>

  <div class="info">
    Waktu: <?= $latihan['waktu_menit'] ?> menit | 
    Soal: <?= count($soal_list) ?> | 
    Deadline: <?= $latihan['deadline'] ?: 'Tidak ada' ?>
  </div>

  <?php foreach ($soal_list as $i => $s): ?>
    <div class="soal">
      <div class="nomor"><?= $i+1 ?></div>
      <div style="margin:20px 0;font-weight:600;font-size:1.1em;"><?= nl2br(htmlspecialchars($s['soal'])) ?></div>
      
      <div class="opsi">
        <?php foreach (['A','B','C','D'] as $huruf): 
          $field = 'pilihan_'.$huruf;
          if (empty($s[$field])) continue;
        ?>
          <label <?= ($s['jawaban_benar'] == $huruf) ? 'class="benar"' : '' ?>>
            <strong><?= $huruf ?>.</strong> <?= htmlspecialchars($s[$field]) ?>
            <?= ($s['jawaban_benar'] == $huruf) ? ' (Jawaban Benar)' : '' ?>
          </label>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="footer">
    Ini preview khusus GURU. Siswa tidak akan melihat jawaban benar.
  </div>
</div>

</body>
</html>