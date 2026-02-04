<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}

$info = $_SESSION['hasil_info'] ?? null;
$salah = $_SESSION['hasil_salah'] ?? [];

if (!$info) {
    die("Tidak ada data hasil. Silakan kerjakan latihan terlebih dahulu.");
}

$bab = $db->query("SELECT judul FROM latihan_bab WHERE id = " . (int)$info['bab_id'])->fetchColumn();
$judul_bab = $bab ?: "Latihan";
$nilai = $info['nilai'];
$benar = $info['benar'];
$total = $info['total'];

// Bersihkan session
unset($_SESSION['hasil_salah'], $_SESSION['hasil_info']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Latihan - <?= htmlspecialchars($judul_bab) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#A7C7D9,#6BA4B8);margin:0;padding:20px;color:#2F3E46;min-height:100vh;}
    .container{max-width:900px;margin:40px auto;background:white;border-radius:20px;padding:40px;box-shadow:0 20px 60px rgba(0,0,0,.2);text-align:center;}
    h1{font-size:2.8rem;color:#4D869C;margin:0 0 10px;}
    .score-circle{width:180px;height:180px;margin:30px auto;background:conic-gradient(#27ae60 <?=$nilai?>%,#eee <?=$nilai?>%);border-radius:50%;display:flex;align-items:center;justify-content:center;}
    .score-text{background:white;width:140px;height:140px;border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:3rem;font-weight:bold;color:#27ae60;}
    .details{margin:40px 0;font-size:1.2rem;background:#f8fcff;padding:25px;border-radius:15px;}
    .wrong-answers{margin-top:40px;background:#fff8f8;padding:25px;border-radius:15px;border:2px solid #e74c3c33;}
    .wrong-item{background:white;margin:12px 0;padding:15px;border-radius:10px;border-left:5px solid #e74c3c;}
    .btn{display:inline-block;margin:30px 10px 0;padding:14px 40px;background:#6BA4B8;color:white;text-decoration:none;border-radius:50px;font-weight:600;transition:.3s;}
    .btn:hover{background:#4D869C;transform:translateY(-5px);}
  </style>
</head>
<body>
<div class="container">
  <h1>Selesai!</h1>
  <p>Kamu telah menyelesaikan latihan</p>
  <h2 style="margin:20px 0;color:#4D869C;">Bab: <?= htmlspecialchars($judul_bab) ?></h2>

  <div class="score-circle">
    <div class="score-text">
      <?= $nilai ?>
      <small style="font-size:0.4em;color:#666;">dari 100</small>
    </div>
  </div>

  <div class="details">
    <p><strong>Jawaban Benar:</strong> <?= $benar ?> dari <?= $total ?> soal</p>
    <p><strong>Nilai Akhir:</strong> <span style="font-size:2em;color:#27ae60;font-weight:bold;"><?= $nilai ?></span></p>
  </div>

  <?php if (!empty($salah)): ?>
  <div class="wrong-answers">
    <h3>Kamu Salah di Soal Berikut:</h3>
    <?php foreach ($salah as $item):
      $soal = $db->query("SELECT nomor_soal, pertanyaan FROM latihan_soal WHERE id = " . $item['soal_id'])->fetch();
      $teks = $soal['pertanyaan'] ?? "Soal tidak ditemukan";
      $nomor = $soal['nomor_soal'] ?? "?";
    ?>
      <div class="wrong-item">
        <strong>Soal <?= $nomor ?>:</strong><br>
        <?= nl2br(htmlspecialchars(substr($teks,0,150))) ?>...<br><br>
        <small>
          <span style="color:#e74c3c;">Jawaban kamu: <?= $item['jawaban_user'] ?></span><br>
          <span style="color:#27ae60;">Jawaban benar: <?= $item['kunci'] ?></span>
        </small>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>
</div>
</body>
</html>