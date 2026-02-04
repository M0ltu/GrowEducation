<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: ../login.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

$nama_guru = "Guru";
try {
    $stmt = $pdo->prepare("SELECT nama FROM users WHERE id = ? AND role = 'guru' LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $nama_guru = trim($row['nama']) ?: "Guru";
    }
} catch (Exception $e) {}

$materi_per_bab = [];
try {
    $stmt = $pdo->query("SELECT * FROM materi ORDER BY bab ASC, urutan ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $materi_per_bab[$row['bab']][] = $row;
    }
} catch (Exception $e) {}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Materi | GrowEducation</title>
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

    main{max-width:1200px;margin:110px auto 80px;padding:0 20px;}
    h2{font-size:2.4rem;margin-bottom:20px;color:var(--dark);text-align:center;}
    .subtitle{color:#555;font-size:1.1rem;margin-bottom:40px;text-align:center;}

    /* TOMBOL TAMBAH DI TENGAH SENDIRI */
    .tambah-wrapper{
      text-align:center;margin:30px 0 50px;
    }
    .btn-tambah{
      display:inline-block;background:var(--secondary);color:white;padding:16px 40px;
      border-radius:50px;text-decoration:none;font-weight:700;font-size:1.2em;transition:0.3s;
      box-shadow:0 8px 25px rgba(107,164,184,0.4);
    }
    .btn-tambah:hover{background:var(--hover);transform:scale(1.05);}

    /* JUDUL BAB DI BAWAH TOMBOL */
    .bab-title{
      font-size:2.2em;text-align:center;margin:0 0 40px;
      padding-bottom:12px;border-bottom:6px solid var(--secondary);display:inline-block;
    }

    .materi-grid{
      display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:35px;margin-top:20px;
    }
    .materi-card{
      background:var(--card-bg);border-radius:22px;overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.12);transition:all 0.4s ease;height:370px;
      display:flex;flex-direction:column;border:3px solid transparent;position:relative;
    }
    .materi-card:hover{
      transform:translateY(-15px);box-shadow:0 25px 50px rgba(107,164,184,0.3);border-color:var(--secondary);
    }
    .cover{
      height:170px;background:linear-gradient(135deg,var(--primary),var(--secondary));
      display:flex;flex-direction:column;align-items:center;justify-content:center;color:white;
    }
    .materi-card:hover .cover{background:linear-gradient(135deg,var(--secondary),var(--hover));}
    .cover i{font-size:4.5rem;margin-bottom:15px;}
    .judul{font-size:1.35rem;font-weight:700;line-height:1.3;padding:0 15px;}
    .body{flex-grow:1;padding:20px 25px 30px;display:flex;flex-direction:column;justify-content:space-between;align-items:center;}
    .btn-buka{background:var(--secondary);color:white;padding:10px 25px;border-radius:50px;text-decoration:none;font-weight:600;}
    .btn-buka:hover{background:var(--hover);}
    .menu-card{position:absolute;bottom:15px;right:15px;width:50px;height:50px;background:rgba(255,255,255,0.95);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 8px 20px rgba(0,0,0,0.2);}
    .menu-options{position:absolute;bottom:70px;right:0;background:white;border-radius:16px;box-shadow:0 15px 40px rgba(0,0,0,0.25);min-width:190px;overflow:hidden;opacity:0;visibility:hidden;transition:0.3s;}
    .menu-options.show{opacity:1;visibility:visible;}
    .menu-options a{display:flex;align-items:center;gap:12px;padding:14px 20px;color:var(--dark);text-decoration:none;font-weight:600;}
    .menu-options a:hover{background:var(--secondary);color:white;}
    .menu-options a.hapus{color:var(--danger);}
    .menu-options a.hapus:hover{background:var(--danger);color:white;}

    footer{background:var(--primary);color:var(--dark);padding:70px 20px;margin-top:120px;text-align:center;font-size:1.1em;}
    .overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:100;}

    @media(max-width:768px){
      .materi-grid{grid-template-columns:1fr;}
      .cover{height:150px;}
      .cover i{font-size:3.8rem;}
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
    <a href="kelola-materi.php" class="active">Materi</a>
    <a href="listlatihan.php">Latihan</a>
    <a href="list_leaderboard.php">Leaderboard</a>
  </nav>
  <div class="header-right">
    <div class="profile-circle" id="profileBtn">
      <?= strtoupper(substr($nama_guru, 0, 1)) ?>
    </div>
    <div class="profile-popup" id="profilePopup">
      <p style="font-size:1.4rem;margin:10px 0;"><strong><?= htmlspecialchars($nama_guru) ?></strong></p>
      <p>Guru IPA</p>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </div>
</header>

<main>
  <h2>Kelola Materi Pembelajaran</h2>
  <p class="subtitle">Atur materi IPA untuk semua bab</p>

  <!-- TOMBOL TAMBAH SENDIRI DI TENGAH -->
  <div class="tambah-wrapper">
    <a href="tambah-materi.php" class="btn-tambah">
      Tambah Materi Baru
    </a>
  </div>

  <!-- SEMUA BAB LANGSUNG DI BAWAH TOMBOL -->
  <?php if (empty($materi_per_bab)): ?>
    <p style="text-align:center;font-size:1.5rem;color:#777;margin-top:50px;">
      Belum ada materi.<br><br>
      Yuk tambah materi pertama kamu!
    </p>
  <?php else: ?>
    <?php foreach ($materi_per_bab as $bab => $materis): ?>
      <h3 class="bab-title">Bab <?= $bab ?></h3>
      <div class="materi-grid">
        <?php foreach ($materis as $m): ?>
          <div class="materi-card">
            <div class="cover">
              <i class="fas fa-book-open"></i>
              <div class="judul"><?= htmlspecialchars($m['judul']) ?></div>
            </div>
            <div class="body">
              <a href="isi-materi.php?id=<?= $m['id'] ?>" class="btn-buka">Buka Materi</a>
              <div class="menu-card">
                <i class="fas fa-ellipsis-v"></i>
                <div class="menu-options">
                  <a href="edit-materi.php?id=<?= $m['id'] ?>"><i class="fas fa-edit"></i> Edit</a>
                  <a href="hapus-materi.php?id=<?= $m['id'] ?>" class="hapus"
                     onclick="return confirm('Yakin hapus materi \"<?= htmlspecialchars($m['judul']) ?>\"?')">
                     <i class="fas fa-trash-alt"></i> Hapus
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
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

  document.addEventListener('click', e => {
    if (e.target.closest('.menu-card')) {
      const menu = e.target.closest('.menu-card').querySelector('.menu-options');
      document.querySelectorAll('.menu-options.show').forEach(m => m !== menu && m.classList.remove('show'));
      menu.classList.toggle('show');
    } else if (!e.target.closest('.header-right')) {
      document.getElementById('profilePopup').style.display = 'none';
      document.getElementById('overlay').style.display = 'none';
      document.querySelectorAll('.menu-options').forEach(m => m.classList.remove('show'));
    }
  });
</script>

</body>
</html>