<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil ID materi
$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
}

// Jika tidak ada ID, ambil materi pertama
if ($id <= 0) {
    $stmt = $pdo->query("SELECT id FROM materi ORDER BY bab ASC, urutan ASC LIMIT 1");
    $first = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($first) {
        $id = $first['id'];
        header("Location: isi-materi.php?id=$id");
        exit();
    } else {
        die("<h2 style='text-align:center;color:#e74c3c;margin:120px 20px;font-family:Poppins;'>Belum ada materi pembelajaran.<br><br><a href='../index.php' style='color:#6BA4B8;font-weight:600;'>Kembali ke Beranda</a></h2>");
    }
}

// Ambil materi yang sedang dibuka
$stmt = $pdo->prepare("SELECT * FROM materi WHERE id = ?");
$stmt->execute([$id]);
$materi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$materi) {
    die("<h2 style='text-align:center;color:#e74c3c;margin:120px 20px;'>Materi tidak ditemukan!</h2>");
}

// Ambil semua materi untuk daftar isi
$all_materi = $pdo->query("SELECT id, bab, judul FROM materi ORDER BY bab, urutan ASC")->fetchAll(PDO::FETCH_ASSOC);

$is_guru = isset($_SESSION['role']) && $_SESSION['role'] === 'guru';
$nama_user = $_SESSION['nama'] ?? 'Siswa';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($materi['judul']) ?> - GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{
      --primary:#A7C7D9;
      --secondary:#6BA4B8;
      --hover:#4D869C;
      --dark:#2F3E46;
      --light:#f0f8ff;
      --accent:#5f9ea0;
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      font-family:'Poppins',sans-serif;
      background:linear-gradient(to bottom, #f0f8ff, #e6f3ff);
      color:var(--dark);
      line-height:1.9;
      min-height:100vh;
    }

    /* Header tetap fixed */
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
      box-shadow:0 4px 20px rgba(0,0,0,0.12);
    }
    .logo img{
      height:130px;
      margin:-40px 0 -40px -10px;
    }
    .back-btn{
      background:var(--secondary);
      color:white;
      padding:12px 28px;
      border-radius:50px;
      text-decoration:none;
      font-weight:600;
      font-size:1em;
      box-shadow:0 6px 20px rgba(107,164,184,0.5);
      transition:0.3s;
    }
    .back-btn:hover{
      background:var(--hover);
      transform:translateY(-3px);
    }

    .container{
      max-width:1100px;
      margin:150px auto 120px;
      padding:20px;
    }

    /* Judul & Bab */
    .bab-label{
      text-align:center;
      background:var(--secondary);
      color:white;
      padding:10px 30px;
      border-radius:50px;
      display:inline-block;
      font-weight:700;
      font-size:1.2em;
      letter-spacing:2px;
      margin-bottom:20px;
      box-shadow:0 6px 15px rgba(107,164,184,0.4);
    }
    h1{
      font-size:2.8em;
      text-align:center;
      margin:20px 0 40px;
      background:linear-gradient(90deg, var(--secondary), var(--hover));
      -webkit-background-clip:text;
      background-clip:text;
      -webkit-text-fill-color:transparent;
      font-weight:800;
    }

    /* Konten materi */
    .content{
      background:white;
      padding:50px;
      border-radius:30px;
      box-shadow:0 15px 50px rgba(0,0,0,0.12);
      font-size:1.22em;
      line-height:2;
      border:1px solid #eee;
    }
    .content img{
      max-width:100%;
      border-radius:20px;
      margin:30px auto;
      display:block;
      box-shadow:0 12px 35px rgba(0,0,0,0.18);
      transition:0.4s;
    }
    .content img:hover{
      transform:scale(1.03);
    }
    .content p{
      margin:20px 0;
      text-align:justify;
    }
    .content h2,.content h3{
      color:var(--secondary);
      margin:35px 0 18px;
      font-weight:700;
    }

    /* FAB Daftar Materi (super cantik untuk siswa) */
    .fab-daftar{
      position:fixed;
      bottom:30px;
      right:30px;
      width:70px;
      height:70px;
      background:linear-gradient(135deg, #6BA4B8, #4D869C);
      color:white;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:32px;
      box-shadow:0 12px 35px rgba(107,164,184,0.6);
      cursor:pointer;
      z-index:997;
      transition:all 0.4s ease;
      animation:pulse 2.5s infinite;
    }
    .fab-daftar:hover{
      transform:scale(1.2);
      box-shadow:0 18px 50px rgba(77,134,156,0.7);
    }
    @keyframes pulse{
      0%{box-shadow:0 12px 35px rgba(107,164,184,0.6);}
      70%{box-shadow:0 12px 60px rgba(107,164,184,0.8);}
      100%{box-shadow:0 12px 35px rgba(107,164,184,0.6);}
    }

    /* Sidebar untuk siswa */
    .sidebar{
      position:fixed;
      top:0;
      left:-360px;
      width:360px;
      height:100vh;
      background:white;
      box-shadow:3px 0 30px rgba(0,0,0,0.2);
      transition:left 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
      z-index:998;
      padding:110px 30px 50px;
      overflow-y:auto;
    }
    .sidebar.active{left:0;}
    .sidebar h3{
      text-align:center;
      font-size:1.8em;
      color:var(--secondary);
      margin-bottom:30px;
      border-bottom:4px solid var(--primary);
      padding-bottom:15px;
    }
    .bab-title-sidebar{
      background:var(--primary);
      color:white;
      padding:14px 20px;
      border-radius:15px;
      font-weight:700;
      margin:20px 0 12px;
      text-align:center;
    }
    .bab-list a{
      display:block;
      padding:16px 22px;
      margin:8px 0;
      background:#f8fbff;
      border-radius:15px;
      text-decoration:none;
      color:var(--dark);
      font-weight:500;
      transition:0.3s;
      border-left:5px solid transparent;
    }
    .bab-list a:hover{
      background:var(--light);
      border-left-color:var(--secondary);
      transform:translateX(10px);
    }
    .bab-list a.active{
      background:var(--secondary);
      color:white;
      font-weight:700;
      border-left-color:var(--hover);
    }

    footer{
      background:var(--primary);
      color:var(--dark);
      text-align:center;
      padding:60px 20px;
      margin-top:150px;
      font-size:1.2em;
      font-weight:500;
    }

    @media(max-width:768px){
      .container{padding:15px;margin-top:130px;}
      h1{font-size:2.3em;}
      .content{padding:35px;font-size:1.15em;}
      .fab-daftar{width:60px;height:60px;font-size:28px;bottom:20px;right:20px;}
      .sidebar{width:300px;left:-320px;padding:100px 20px 40px;}
      .bab-label{font-size:1.1em;padding:8px 20px;}
    }
  </style>
</head>
<body>

<header>
  <div class="logo">
    <img src="img/ExploreIpa.png" alt="Logo GrowEducation">
  </div>
  <div>
    <?php if ($is_guru): ?>
      <a href="dashboard.php" class="back-btn">Kembali ke Kelola</a>
    <?php else: ?>
      <a href="dashboard.php" class="back-btn">Kembali ke beranda</a>
    <?php endif; ?>
  </div>
</header>

<!-- Tombol Daftar Materi (FAB) -->
<div class="fab-daftar" onclick="document.querySelector('.sidebar').classList.toggle('active')">
  <i class="fas fa-book-open"></i>
</div>

<!-- Sidebar Daftar Isi -->
<div class="sidebar">
  <h3>Daftar Materi</h3>
  <?php
  $current_bab = 0;
  foreach ($all_materi as $item):
    if ($item['bab'] != $current_bab):
      if ($current_bab != 0) echo '</div></div>';
      $current_bab = $item['bab'];
      echo "<div class='bab-group'>";
      echo "<div class='bab-title-sidebar'>Bab $current_bab</div>";
      echo "<div class='bab-list'>";
    endif; ?>
    <a href="isi-materi.php?id=<?= $item['id'] ?>" 
       <?= $item['id'] == $materi['id'] ? 'class="active"' : '' ?>>
      <?= htmlspecialchars($item['judul']) ?>
    </a>
  <?php 
  endforeach;
  if ($current_bab != 0) echo '</div></div>';
  ?>
</div>

<div class="container">
  <div class="bab-label">Bab <?= $materi['bab'] ?></div>
  <h1><?= htmlspecialchars($materi['judul']) ?></h1>

  <!-- Konten Materi (tanpa gambar sampul) -->
  <div class="content">
    <?= $materi['konten'] ?>
  </div>
</div>

<footer>
  <p>© 2025 GrowEducation — Belajar IPA Jadi Seru dan Menyenangkan!</p>
</footer>

<script>
// Tutup sidebar saat klik di luar
document.addEventListener('click', function(e) {
  const sidebar = document.querySelector('.sidebar');
  const fab = document.querySelector('.fab-daftar');
  if (!sidebar.contains(e.target) && !fab.contains(e.target)) {
    sidebar.classList.remove('active');
  }
});
</script>

</body>
</html>