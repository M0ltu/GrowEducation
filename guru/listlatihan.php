<?php
session_start();

// Proteksi: hanya guru
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: ../login.php");
    exit();
}
$nama_guru = $_SESSION['nama_lengkap'] ?? 'Guru';

// Koneksi Database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// HAPUS LATIHAN + SEMUA SOALNYA
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $pdo->prepare("DELETE FROM latihan_soal WHERE bab_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM latihan_bab WHERE id = ?")->execute([$id]);
    header("Location: listlatihan.php?deleted=1");
    exit();
}

// Ambil semua latihan + jumlah soal
$stmt = $pdo->query("
    SELECT b.*, COALESCE(COUNT(s.id), 0) AS total_soal
    FROM latihan_bab b
    LEFT JOIN latihan_soal s ON b.id = s.bab_id
    GROUP BY b.id
    ORDER BY b.id DESC
");
$latihan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Latihan | GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{
      --primary:#A7C7D9;--secondary:#6BA4B8;--hover:#4D869C;--dark:#2F3E46;--light:#D8E6ED;
      --card-bg:#ffffff;--success:#27ae60;--danger:#e74c3c;
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Poppins',sans-serif;background:var(--light);color:var(--dark);line-height:1.7;}

    header{
      background:var(--primary);padding:15px 20px;display:flex;justify-content:space-between;
      align-items:center;position:fixed;width:100%;top:0;z-index:1000;
      box-shadow:0 6px 20px rgba(0,0,0,0.12);
    }
    .logo img{height:135px;margin:-42px 0 -42px -10px;}
    .nav-menu a{
      color:var(--dark);text-decoration:none;padding:10px 20px;border-radius:12px;
      font-weight:600;transition:0.3s;margin:0 5px;
    }
    .nav-menu a:hover,.nav-menu a.active{background:var(--hover);color:white;}
    .header-right{gap:15px;display:flex;align-items:center;}
    .profile-circle{
      background:var(--secondary);color:white;width:44px;height:44px;border-radius:50%;
      display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:1.2em;cursor:pointer;
    }
    .profile-popup{
      position:absolute;top:85px;right:20px;background:white;border-radius:16px;padding:20px;
      width:230px;text-align:center;box-shadow:0 15px 40px rgba(0,0,0,0.22);display:none;z-index:200;
    }
    .profile-popup::before{
      content:'';position:absolute;top:-10px;right:25px;width:20px;height:20px;
      background:white;transform:rotate(45deg);
    }
    .logout-btn{
      background:var(--secondary);color:white;padding:10px 24px;border-radius:12px;
      text-decoration:none;font-weight:600;margin-top:12px;display:inline-block;transition:0.3s;
    }
    .logout-btn:hover{background:var(--hover);transform:scale(1.05);}

    main{max-width:1200px;margin:110px auto 60px;padding:0 20px;text-align:center;}
    h2{font-size:2.4rem;margin-bottom:20px;color:var(--dark);}
    .subtitle{color:#555;font-size:1.1rem;margin-bottom:30px;}

    .btn-tambah{
      display:inline-block;background:var(--secondary);color:white;padding:16px 40px;
      border-radius:50px;text-decoration:none;font-weight:700;font-size:1.2em;transition:0.3s;
      box-shadow:0 8px 25px rgba(107,164,184,0.4);
    }
    .btn-tambah:hover{background:var(--hover);transform:scale(1.05);}

    .latihan-grid{
      display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:35px;margin-top:50px;
    }
    .latihan-card{
      background:var(--card-bg);border-radius:22px;overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.12);transition:all 0.4s ease;height:370px; /* dikurangi sedikit */
      display:flex;flex-direction:column;border:3px solid transparent;
    }
    .latihan-card:hover{
      transform:translateY(-15px);box-shadow:0 25px 50px rgba(107,164,184,0.3);border-color:var(--secondary);
    }

    .latihan-cover{
      height:170px;background:linear-gradient(135deg,var(--primary),var(--secondary));
      display:flex;flex-direction:column;align-items:center;justify-content:center;color:white;
    }
    .latihan-card:hover .latihan-cover{
      background:linear-gradient(135deg,var(--secondary),var(--hover));
    }
    .latihan-icon{font-size:4.5rem;margin-bottom:15px;}
    .latihan-judul{font-size:1.35rem;font-weight:700;line-height:1.3;padding:0 15px;}

    .latihan-body{
      flex-grow:1;padding:20px 25px 30px; /* padding atas dikurangi */
      display:flex;flex-direction:column;justify-content:space-between;align-items:center;
    }
    .soal-count{
      background:var(--success);color:white;padding:7px 20px;border-radius:30px;
      font-size:0.95em;font-weight:600;margin-bottom:8px; /* jarak ke tombol diperkecil */
    }
    .aksi{
      display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-top:5px;
    }
    .btn{
      padding:10px 20px;border-radius:50px;text-decoration:none;font-weight:600;
      font-size:0.9rem;transition:0.3s;display:inline-flex;align-items:center;gap:6px;
    }
    .btn-edit{background:var(--secondary);color:white;}
    .btn-edit:hover{background:var(--hover);}
    .btn-hapus{background:var(--danger);color:white;}
    .btn-hapus:hover{background:#c0392b;}

    footer{
      background:var(--primary);color:var(--dark);padding:70px 20px;margin-top:120px;text-align:center;
      font-size:1.1em;
    }

    @media(max-width:768px){
      .latihan-grid{grid-template-columns:1fr;}
      .latihan-cover{height:150px;}
      .latihan-icon{font-size:3.8rem;}
      .aksi{gap:10px;}
      .btn{font-size:0.85rem;padding:9px 16px;}
    }
  </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
  <div class="logo">
    <img src="ExploreIpa.png" alt="GrowEducation">
  </div>
  <nav class="nav-menu">
    <a href="dashboard.php">Beranda</a>
    <a href="kelola-materi.php">Materi</a>
    <a href="listlatihan.php" class="active">Latihan</a>
    <a href="list_leaderboard.php">Leaderboard</a>
  </nav>
  <div class="header-right">
    <div class="profile-circle" id="profileBtn">
      <?= strtoupper(substr($nama_guru, 0, 1)) ?>
    </div>
    <div class="profile-popup" id="profilePopup">
      <p style="font-size:1.4rem;margin:10px 0;"><strong><?= htmlspecialchars($nama_guru) ?></strong></p>
      <p>Guru</p>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

<main>
  <h2>Daftar Latihan Soal</h2>
  <p class="subtitle">Kelola latihan soal IPA untuk siswa</p>

  <a href="tambah_latihan.php" class="btn-tambah">
    Tambah Latihan Baru
  </a>

  <?php if (empty($latihan_list)): ?>
    <p style="margin-top:70px;font-size:1.4rem;color:#777;">
      Belum ada latihan soal.<br><br>
      Klik tombol di atas untuk membuat latihan baru.
    </p>
  <?php else: ?>
    <div class="latihan-grid">
      <?php foreach ($latihan_list as $l): ?>
        <div class="latihan-card">
          <div class="latihan-cover">
            <div class="latihan-icon"><i class="fas fa-clipboard-list"></i></div>
            <div class="latihan-judul"><?= htmlspecialchars($l['judul']) ?></div>
          </div>
          <div class="latihan-body">
            <div class="soal-count">
              <?= $l['total_soal'] ?> Soal
            </div>
            <div class="aksi">
              <a href="editlatihan.php?id=<?= $l['id'] ?>" class="btn btn-edit">
                Edit
              </a>
              <a href="listlatihan.php?hapus=<?= $l['id'] ?>" 
                 class="btn btn-hapus"
                 onclick="return confirm('Yakin ingin menghapus latihan \"<?= htmlspecialchars($l['judul']) ?>\" dan semua soalnya?')">
                 Hapus
              </a>
            </div>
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