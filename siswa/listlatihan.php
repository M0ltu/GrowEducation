<?php
session_start();

// Proteksi: hanya murid yang boleh masuk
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

// Ambil semua latihan
$stmt = $pdo->query("SELECT id, judul FROM latihan_bab ORDER BY id ASC");
$latihans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Latihan Soal - GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{
      --primary:#A7C7D9;
      --secondary:#6BA4B8;
      --hover:#4D869C;
      --dark:#2F3E46;
      --light:#f0f8ff;
      --card-bg:#ffffff;
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      font-family:'Poppins',sans-serif;
      background:linear-gradient(to bottom, #f0f8ff, #e6f3ff);
      color:var(--dark);
      line-height:1.7;
      padding-top:80px;
    }

    header{
      background:var(--primary);
      padding:15px 20px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      position:fixed;
      width:100%;
      top:0;
      z-index:1000;
      box-shadow:0 6px 20px rgba(0,0,0,0.12);
    }
    .logo img{height:135px;margin:-42px 0 -42px -10px;}
    .nav-menu a{
      color:var(--dark);text-decoration:none;padding:10px 20px;
      border-radius:12px;font-weight:600;transition:0.3s;margin:0 5px;
    }
    .nav-menu a:hover,.nav-menu a.active{background:var(--hover);color:white;}
    .header-right{gap:15px;display:flex;align-items:center;}
    .profile-circle{
      background:var(--secondary);color:white;width:44px;height:44px;
      border-radius:50%;display:flex;align-items:center;justify-content:center;
      font-weight:bold;font-size:1.2em;cursor:pointer;
    }
    .profile-popup{
      position:absolute;top:85px;right:20px;background:white;
      border-radius:16px;padding:20px;width:230px;text-align:center;
      box-shadow:0 15px 40px rgba(0,0,0,0.22);display:none;z-index:200;
    }
    .profile-popup::before{
      content:'';position:absolute;top:-10px;right:25px;
      width:20px;height:20px;background:white;transform:rotate(45deg);
    }
    .logout-btn{
      background:var(--secondary);color:white;padding:10px 24px;
      border-radius:12px;text-decoration:none;font-weight:600;margin-top:12px;display:inline-block;
      transition:0.3s;
    }
    .logout-btn:hover{background:var(--hover);transform:scale(1.05);}

    .hero{
      background:linear-gradient(135deg, var(--primary), #8ab9d3);
      padding:80px 20px 60px;text-align:center;color:var(--dark);
    }
    .hero h1{
      font-size:3rem;font-weight:800;margin-bottom:10px;
      background:linear-gradient(90deg, white, #f0f8ff);
      -webkit-background-clip:text;background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    main{max-width:1200px;margin:40px auto;padding:0 20px;}

    .latihan-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
      gap:35px;
      margin-top:30px;
    }
    .latihan-card{
      background:var(--card-bg);border-radius:22px;overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.12);transition:all 0.4s ease;
      height:340px;display:flex;flex-direction:column;
      border:3px solid transparent;
    }
    .latihan-card:hover{
      transform:translateY(-15px);box-shadow:0 25px 50px rgba(107,164,184,0.3);
      border-color:var(--secondary);
    }

    .latihan-cover{
      height:170px;
      background:linear-gradient(135deg, var(--primary), var(--secondary));
      display:flex;flex-direction:column;align-items:center;
      justify-content:center;color:white;padding:20px;text-align:center;
    }
    .latihan-card:hover .latihan-cover{
      background:linear-gradient(135deg, var(--secondary), var(--hover));
    }
    .latihan-icon{font-size:4.5rem;margin-bottom:15px;opacity:0.95;}
    .latihan-judul{font-size:1.35rem;font-weight:700;line-height:1.3;}

    .latihan-content{
      flex-grow:1;padding:25px;display:flex;flex-direction:column;
      justify-content:space-between;align-items:center;
    }
    .buka-btn{
      background:var(--secondary);color:white;padding:14px 32px;
      border-radius:50px;text-decoration:none;font-weight:700;
      font-size:1.1em;transition:0.3s;box-shadow:0 6px 20px rgba(107,164,184,0.4);
    }
    .buka-btn:hover{
      background:var(--hover);transform:scale(1.08);
    }

    .no-latihan{
      text-align:center;padding:100px 20px;color:#777;font-size:1.3em;
    }

    footer{
      background:var(--primary);color:var(--dark);padding:70px 20px;
      margin-top:120px;text-align:center;font-size:1.1em;
    }

    @media(max-width:768px){
      .hero h1{font-size:2.4rem;}
      .latihan-grid{grid-template-columns:1fr;}
      .latihan-cover{height:150px;}
      .latihan-icon{font-size:3.8rem;}
    }
  </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
  <div class="logo">
    <img src="img/ExploreIpa.png" alt="GrowEducation">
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
      <p>Siswa</p>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

<section class="hero">
  <h1>Latihan Soal IPA</h1>
  <p>Pilih latihan sesuai bab yang ingin kamu kerjakan!</p>
</section>

<main>
  <?php if (empty($latihans)): ?>
    <div class="no-latihan">
      <h2>Belum Ada Latihan</h2>
      <p>Guru sedang menyiapkan soal-soal seru untukmu. Tunggu ya!</p>
    </div>
  <?php else: ?>
    <div class="latihan-grid">
      <?php foreach ($latihans as $l): ?>
        <div class="latihan-card">
          <div class="latihan-cover">
            <div class="latihan-icon"><i class="fas fa-clipboard-list"></i></div>
            <div class="latihan-judul"><?= htmlspecialchars($l['judul']) ?></div>
          </div>
          <div class="latihan-content">
            <a href="deskripsi_soal.php?id=<?= $l['id'] ?>" class="buka-btn">
              Kerjakan Soal
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<footer>
  <p>© 2025 GrowEducation — Belajar IPA Jadi Seru dan Menyenangkan!</p>
</footer>

<script>
  // Profile popup
  document.getElementById('profileBtn').addEventListener('click', e => {
    e.stopPropagation();
    const p = document.getElementById('profilePopup');
    const o = document.getElementById('overlay');
    p.style.display = p.style.display === 'block' ? 'none' : 'block';
    o.style.display = p.style.display;
  });

  document.addEventListener('click', () => {
    document.getElementById('profilePopup').style.display = 'none';
    document.getElementById('overlay').style.display = 'none';
  });
</script>

</body>
</html>