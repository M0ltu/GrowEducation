<?php
session_start();

// Proteksi: hanya murid
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'murid') {
    header("Location: ../login.php");
    exit();
}
$nama = $_SESSION['nama_lengkap'] ?? 'Murid';

// Koneksi DB
try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Ambil ID bab dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("ID latihan tidak valid!");

// Ambil data bab
$stmt = $pdo->prepare("SELECT * FROM latihan_bab WHERE id = ?");
$stmt->execute([$id]);
$latihan = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$latihan) die("Latihan tidak ditemukan!");

// Cek apakah sudah mengerjakan
$cek = $pdo->prepare("SELECT nilai FROM latihan_nilai WHERE user_id = ? AND bab_id = ?");
$cek->execute([$_SESSION['user_id'], $id]);
$hasil = $cek->fetch();

$sudah_selesai = $hasil !== false;
$nilai_akhir   = $sudah_selesai ? $hasil['nilai'] : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($latihan['judul']) ?> - GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{
      --primary:#A7C7D9;--secondary:#6BA4B8;--hover:#4D869C;--dark:#2F3E46;--light:#f0f8ff;
      --success:#27ae60;--warning:#f39c12;
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Poppins',sans-serif;background:linear-gradient(to bottom,#f0f8ff,#e6f3ff);color:var(--dark);padding-top:80px;}
    header{
      background:var(--primary);padding:15px 20px;display:flex;justify-content:space-between;align-items:center;
      position:fixed;top:0;width:100%;z-index:1000;box-shadow:0 6px 20px rgba(0,0,0,0.12);
    }
    .logo img{height:135px;margin:-42px 0 -42px -10px;}
    .nav-menu a{color:var(--dark);text-decoration:none;padding:10px 20px;border-radius:12px;font-weight:600;transition:0.3s;margin:0 5px;}
    .nav-menu a:hover,.nav-menu a.active{background:var(--hover);color:white;}
    .header-right{gap:15px;display:flex;align-items:center;}
    .profile-circle{
      background:var(--secondary);color:white;width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;
      font-weight:bold;font-size:1.2em;cursor:pointer;
    }
    .profile-popup{
      position:absolute;top:85px;right:20px;background:white;border-radius:16px;padding:20px;width:230px;text-align:center;
      box-shadow:0 15px 40px rgba(0,0,0,0.22);display:none;z-index:200;
    }
    .profile-popup::before{
      content:'';position:absolute;top:-10px;right:25px;width:20px;height:20px;background:white;transform:rotate(45deg);
    }
    .logout-btn{
      background:var(--secondary);color:white;padding:10px 24px;border-radius:12px;text-decoration:none;font-weight:600;margin-top:12px;display:inline-block;transition:0.3s;
    }
    .logout-btn:hover{background:var(--hover);transform:scale(1.05);}

    .hero{
      background:linear-gradient(135deg,var(--primary),#8ab9d3);padding:90px 20px 70px;text-align:center;color:white;
    }
    .hero h1{
      font-size:3rem;font-weight:800;margin-bottom:15px;
      background:linear-gradient(90deg,white,#f0f8ff);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
    }
    .hero p{font-size:1.3rem;opacity:0.95;}

    main{max-width:1000px;margin:40px auto;padding:0 20px;}
    .box{
      background:white;border-radius:20px;padding:40px;box-shadow:0 15px 45px rgba(0,0,0,0.12);margin-bottom:40px;
    }
    .box h2{font-size:1.8rem;color:var(--secondary);margin-bottom:20px;}

    .status-selesai{
      text-align:center;padding:35px;background:#f8fff8;border:3px solid #27ae6044;border-radius:20px;margin:40px 0;
      font-size:1.4rem;color:var(--success);font-weight:600;
    }
    .status-selesai i{font-size:2.5rem;margin-bottom:15px;display:block;}
    .nilai-besar{
      font-size:3.5rem;font-weight:800;color:var(--success);margin:10px 0;
    }

    .btn{
      display:inline-block;background:var(--success);color:white;padding:18px 50px;border-radius:50px;text-decoration:none;
      font-weight:700;font-size:1.3rem;transition:0.4s;box-shadow:0 10px 30px rgba(39,174,96,0.4);
    }
    .btn:hover{background:#219653;transform:scale(1.08);}

    footer{
      background:var(--primary);color:var(--dark);padding:70px 20px;margin-top:120px;text-align:center;font-size:1.1em;
    }
  </style>
</head>
<body>

<header>
  <div class="logo">
    <img src="ExploreIpa.png" alt="Logo">
  </div>
  <nav class="nav-menu">
    <a href="dashboard.php">Beranda</a>
    <a href="listlatihan.php" class="active">Latihan</a>
    <a href="https://m0ltu.github.io/.github/" target="_blank">Game</a>
  </nav>
  <div class="header-right">
    <div class="profile-circle" id="profileBtn">
      <?= strtoupper(substr($nama, 0, 1)) ?>
    </div>
    <div class="profile-popup" id="profilePopup">
      <p style="font-size:1.4rem;margin:10px 0;"><strong><?= htmlspecialchars($nama) ?></strong></p>
      <p>Murid</p>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

<section class="hero">
  <h1><?= htmlspecialchars($latihan['judul']) ?></h1>
  <p>Yuk uji pemahamanmu dengan mengerjakan latihan ini!</p>
</section>

<main>
  <div class="box">
    <h2>Instruksi Pengerjaan</h2>
    <p><?= nl2br(htmlspecialchars($latihan['instruksi'] ?: 'Kerjakan semua soal dengan teliti. Semangat!')) ?></p>
  </div>

  <?php if ($latihan['catatan']): ?>
  <div class="box">
    <h2>Catatan dari Guru</h2>
    <div style="padding:20px;background:#fff8e1;border-left:5px solid var(--warning);border-radius:8px;">
      <?= nl2br(htmlspecialchars($latihan['catatan'])) ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- TOMBOL AKSI -->
  <div style="text-align:center;margin:60px 0;">
    <?php if ($sudah_selesai): ?>
      <!-- SUDAH SELESAI → HANYA INFO + NILAI -->
      <div class="status-selesai">
        <i class="fas fa-check-circle"></i>
        Selamat! Kamu sudah menyelesaikan latihan ini
        <div class="nilai-besar"><?= $nilai_akhir ?></div>
        <small style="font-size:1rem;color:#555;">Nilai akhir kamu</small>
      </div>
      <!-- TIDAK ADA TOMBOL APA PUN -->
    <?php else: ?>
      <!-- BELUM KERJAKAN → TOMBOL MULAI -->
      <a href="latihan.php?id=<?= $id ?>" class="btn">
        Kerjakan Soal Sekarang
      </a>
    <?php endif; ?>
  </div>
</main>

<footer>
  <p>© 2025 GrowEducation — Belajar IPA Jadi Seru dan Menyenangkan!</p>
</footer>

<script>
  document.getElementById('profileBtn').addEventListener('click', e => {
    e.stopPropagation();
    const popup = document.getElementById('profilePopup');
    popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
  });
  document.addEventListener('click', () => {
    document.getElementById('profilePopup').style.display = 'none';
  });
</script>

</body>
</html>