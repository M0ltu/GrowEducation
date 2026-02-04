<?php
session_start();

// Proteksi: hanya siswa yang boleh masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'murid') {
    header("Location: ../login.php");
    exit();
}
$nama = $_SESSION['nama_lengkap'] ?? 'murid';

// Koneksi DB
try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Ambil semua materi, urutkan per bab dan urutan
$stmt = $pdo->query("SELECT id, bab, judul FROM materi ORDER BY bab ASC, urutan ASC");
$materi_per_bab = [];
$all_materi = []; // Untuk fitur "materi selanjutnya"

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $materi_per_bab[$row['bab']][] = $row;
    $all_materi[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - GrowEducation</title>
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
      border-radius:12px;font-weight:600;transition:0.3s;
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
      padding:100px 20px 70px;text-align:center;color:var(--dark);
      margin-top:70px;
    }
    .hero h1{
      font-size:3.2rem;font-weight:800;margin-bottom:12px;
      background:linear-gradient(90deg, white, #f0f8ff);
      -webkit-background-clip:text;background-clip:text;
      -webkit-text-fill-color:transparent;
    }
    .hero p{font-size:1.4rem;opacity:0.95;}

    main{max-width:1200px;margin:50px auto;padding:0 20px;}

    .bab-container{margin-bottom:70px;}
    .bab-title{
      font-size:2.3rem;color:var(--dark);margin-bottom:35px;
      padding-bottom:12px;border-bottom:6px solid var(--secondary);
      display:inline-block;font-weight:700;
    }

    .materi-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
      gap:32px;
    }
    .materi-card{
      background:var(--card-bg);border-radius:22px;overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.12);transition:all 0.4s ease;
      height:340px;display:flex;flex-direction:column;
      border:3px solid transparent;
    }
    .materi-card:hover{
      transform:translateY(-15px);box-shadow:0 25px 50px rgba(107,164,184,0.3);
      border-color:var(--secondary);
    }

    /* COVER WARNA (sama seperti navbar) */
    .materi-cover{
      height:170px;
      background:linear-gradient(135deg, var(--primary), var(--secondary));
      display:flex;flex-direction:column;align-items:center;
      justify-content:center;color:white;padding:20px;text-align:center;
      transition:0.4s;
    }
    .materi-card:hover .materi-cover{
      background:linear-gradient(135deg, var(--secondary), var(--hover));
    }
    .materi-icon{font-size:4.5rem;margin-bottom:15px;opacity:0.95;}
    .materi-judul{font-size:1.35rem;font-weight:700;line-height:1.3;}

    .materi-content{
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

    /* Tombol Materi Selanjutnya per Bab */
    .next-chapter{
      text-align:center;margin-top:40px;
    }
    .next-chapter a{
      background:var(--secondary);color:white;padding:16px 40px;
      border-radius:50px;text-decoration:none;font-weight:700;
      font-size:1.2em;display:inline-flex;align-items:center;gap:12px;
      box-shadow:0 10px 30px rgba(107,164,184,0.5);transition:0.4s;
    }
    .next-chapter a:hover{
      background:var(--hover);transform:translateY(-5px);
      box-shadow:0 15px 40px rgba(77,134,156,0.6);
    }

    .no-materi{
      text-align:center;padding:80px 20px;color:#777;
    }
    .no-materi h2{font-size:2.2rem;margin-bottom:20px;}

    footer{
      background:var(--primary);color:var(--dark);padding:70px 20px;
      margin-top:120px;text-align:center;font-size:1.1em;
    }

    @media(max-width:768px){
      .hero h1{font-size:2.5rem;}
      .hero p{font-size:1.2rem;}
      .materi-grid{grid-template-columns:1fr;}
      .bab-title{font-size:2rem;}
      .materi-cover{height:150px;}
      .materi-icon{font-size:3.8rem;}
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
    <a href="dashboard.php" class="active">Beranda</a>
    <a href="listlatihan.php">Latihan</a>
    <a href="../../maze_game/index.html">Game</a>
  </nav>
  <div class="header-right">
    <div class="profile-circle" id="profileBtn">S</div>
    <div class="profile-popup" id="profilePopup">
      <p style="font-size:1.4rem;margin:10px 0;"><strong><?= htmlspecialchars($nama) ?></strong></p>
      <p>Siswa</p>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

<section class="hero">
  <h1>Selamat Datang, <?= htmlspecialchars($nama) ?>!</h1>
  <p>Yuk mulai belajar IPA dengan cara yang seru dan mudah dipahami!</p>
</section>

<main>
  <?php if (empty($materi_per_bab)): ?>
    <div class="no-materi">
      <h2>Belum Ada Materi</h2>
      <p>Guru sedang menyiapkan materi pembelajaran untukmu. Sabar ya!</p>
    </div>
  <?php else: ?>
    <?php foreach ($materi_per_bab as $bab => $materis): ?>
      <div class="bab-container">
        <h2 class="bab-title">Bab <?= $bab ?></h2>
        <div class="materi-grid">
          <?php foreach ($materis as $m): ?>
            <div class="materi-card">
              <div class="materi-cover">
                <div class="materi-icon"><i class="fas fa-book-open"></i></div>
                <div class="materi-judul"><?= htmlspecialchars($m['judul']) ?></div>
              </div>
              <div class="materi-content">
                <a href="isi-materi.php?id=<?= $m['id'] ?>" class="buka-btn">
                  Buka Materi
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Tombol Materi Selanjutnya (otomatis ke materi pertama bab ini) -->
        <?php if (!empty($materis)): ?>
          <div class="next-chapter">
            <a href="isi-materi.php?id=<?= $materis[0]['id'] ?>">
              Lanjut ke Materi Bab <?= $bab ?> <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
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

// Tutup popup saat klik luar
document.addEventListener('click', () => {
  document.querySelectorAll('.profile-popup').forEach(el => el.style.display = 'none');
  document.getElementById('overlay').style.display = 'none';
});
</script>

</body>
</html>