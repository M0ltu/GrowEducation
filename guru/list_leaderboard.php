<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: ../login.php");
    exit();
}

$db = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$q = $db->query("SELECT id, judul FROM latihan_bab ORDER BY id ASC");
$bab = $q->fetchAll(PDO::FETCH_ASSOC);
$nama_guru = $_SESSION['nama_lengkap'] ?? 'Guru';
$inisial = strtoupper(substr($nama_guru, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leaderboard | GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    <?php include "style-leaderboard.css"; ?>

    :root{
      --primary:#A7C7D9;--secondary:#6BA4B8;--hover:#4D869C;--dark:#2F3E46;--light:#f0f8ff;
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Poppins',sans-serif;background:linear-gradient(to bottom,#f0f8ff,#e6f3ff);color:var(--dark);padding-top:90px;}
    
    header{
      background:var(--primary);padding:15px 20px;display:flex;justify-content:space-between;align-items:center;
      position:fixed;top:0;width:100%;z-index:1000;box-shadow:0 6px 20px rgba(0,0,0,0.12);
    }
    .logo img{height:135px;margin:-42px 0 -42px -10px;}
    .nav-menu a{
      color:var(--dark);text-decoration:none;padding:10px 20px;border-radius:12px;font-weight:600;transition:0.3s;margin:0 5px;
    }
    .nav-menu a:hover,.nav-menu a.active{background:var(--hover);color:white;}
    .header-right{gap:15px;display:flex;align-items:center;}
    .profile-circle{
      background:var(--secondary);color:white;width:44px;height:44px;border-radius:50%;
      display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:1.2em;cursor:pointer;
    }
    .profile-popup{
      position:absolute;top:85px;right:20px;background:white;border-radius:16px;padding:20px;width:230px;text-align:center;
      box-shadow:0 15px 40px rgba(0,0,0,0.22);display:none;z-index:200;
    }
    .profile-popup::before{
      content:'';position:absolute;top:-10px;right:25px;width:20px;height:20px;background:white;transform:rotate(45deg);
    }
    .logout-btn{
      background:var(--secondary);color:white;padding:10px 24px;border-radius:12px;text-decoration:none;
      font-weight:600;margin-top:12px;display:inline-block;transition:0.3s;
    }
    .logout-btn:hover{background:var(--hover);transform:scale(1.05);}

    main{max-width:1100px;margin:40px auto;padding:0 20px;}
    main h2{
      text-align:center;font-size:2.5rem;color:var(--dark);margin:30px 0 50px;font-weight:800;
      background:linear-gradient(90deg,var(--secondary),var(--primary));
      -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
    }

    .materi-grid{
      display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:30px;
    }
    .materi-card{
      background:linear-gradient(135deg,#6BA4B8,#A7C7D9);color:white;text-align:center;
      padding:40px 20px;border-radius:20px;box-shadow:0 12px 35px rgba(107,164,184,0.35);
      transition:0.4s;position:relative;overflow:hidden;
    }
    .materi-card::before{
      content:"";position:absolute;top:-50%;left:-50%;width:200%;height:200%;
      background:rgba(255,255,255,0.15);transform:rotate(30deg);pointer-events:none;
    }
    .materi-card:hover{
      transform:translateY(-12px);box-shadow:0 25px 50px rgba(107,164,184,0.5);
    }
    .materi-card h3{
      font-size:1.6rem;margin:10px 0 15px;font-weight:700;
    }
    .materi-card p{
      font-size:1.1rem;opacity:0.95;margin-bottom:20px;
    }
    .edit-btn{
      display:inline-block;background:white;color:#6BA4B8;padding:14px 35px;
      border-radius:50px;text-decoration:none;font-weight:700;transition:0.3s;
    }
    .edit-btn:hover{
      background:#f0f8ff;transform:scale(1.08);box-shadow:0 8px 25px rgba(0,0,0,0.2);
    }
    .no-data{
      text-align:center;padding:80px;color:#777;font-size:1.4rem;
    }

    footer{
      background:var(--primary);color:var(--dark);padding:70px 20px;margin-top:120px;text-align:center;
    }
    .overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);display:none;z-index:99;}

    @media(max-width:768px){
      .nav-menu{display:none;}
      .menu-toggle{display:block !important;cursor:pointer;}
      .menu-toggle span{display:block;width:30px;height:3px;background:var(--dark);margin:6px 0;transition:0.3s;}
      .dropdown-menu{display:none;position:absolute;top:70px;right:10px;background:white;
        border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:200px;overflow:hidden;}
      .dropdown-menu a{display:block;padding:15px 20px;color:var(--dark);text-decoration:none;border-bottom:1px solid #eee;}
      .dropdown-menu a.active,.dropdown-menu a:hover{background:var(--secondary);color:white;}
      .dropdown-menu.show{display:block;}
    }
  </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<!-- HEADER SAMA PERSIS DENGAN HALAMAN LAIN -->
<header>
  <div class="logo">
    <img src="ExploreIpa.png" alt="GrowEducation">
  </div>
  <nav class="nav-menu">
    <a href="dashboard.php">Beranda</a>
    <a href="kelola-materi.php">Materi</a>
    <a href="listlatihan.php">Latihan</a>
    <a href="list_leaderboard.php" class="active">Leaderboard</a>
  </nav>

  <div class="menu-toggle" id="menuButton">
    <span></span><span></span><span></span>
  </div>

  <div class="dropdown-menu" id="dropdown-menu">
    <a href="dashboard.php">Beranda</a>
    <a href="kelola-materi.php">Materi</a>
    <a href="listlatihan.php">Latihan</a>
    <a href="list_leaderboard.php" class="active">Leaderboard</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
  </div>

  <div class="header-right">
    <div class="profile-circle" id="profileBtn"><?= $inisial ?></div>
    <div class="profile-popup" id="profilePopup">
      <p style="font-size:1.4rem;margin:10px 0;"><strong><?= htmlspecialchars($nama_guru) ?></strong></p>
      <p>Guru</p>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

<main>
  <h2>Leaderboard Nilai Murid</h2>

  <?php if (empty($bab)): ?>
    <div class="no-data">
      <i class="fas fa-trophy" style="font-size:4rem;color:#ddd;margin-bottom:20px;"></i>
      <p>Belum ada latihan yang dibuat.<br>Silakan buat latihan terlebih dahulu.</p>
    </div>
  <?php else: ?>
    <div class="materi-grid">
      <?php foreach ($bab as $b): ?>
        <div class="materi-card">
          <h3>BAB <?= $b['id'] ?></h3>
          <p><?= htmlspecialchars($b['judul'] ?? "Latihan Bab " . $b['id']) ?></p>
          <a href="leaderboard.php?bab=<?= $b['id'] ?>" class="edit-btn">
            Lihat Leaderboard
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<footer>
  <p>© 2025 GrowEducation — Belajar IPA Jadi Seru dan Menyenangkan!</p>
</footer>

<script>
// Toggle menu mobile
document.getElementById('menuButton').addEventListener('click', function(e) {
  e.stopPropagation();
  const menu = document.getElementById('dropdown-menu');
  menu.classList.toggle('show');
});

// Profile popup
document.getElementById('profileBtn').addEventListener('click', function(e) {
  e.stopPropagation();
  const popup = document.getElementById('profilePopup');
  const overlay = document.getElementById('overlay');
  popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
  overlay.style.display = popup.style.display;
});

// Tutup saat klik di luar
document.addEventListener('click', function() {
  document.getElementById('profilePopup').style.display = 'none';
  document.getElementById('dropdown-menu').classList.remove('show');
  document.getElementById('overlay').style.display = 'none';
});
</script>

</body>
</html>