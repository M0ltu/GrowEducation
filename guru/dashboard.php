<?php
session_start();

// Cek apakah user sudah login dan berperan sebagai guru
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: ../login/login.php");
    exit();
}

// === TAMBAHAN: AMBIL NAMA LENGKAP DARI DATABASE ===
try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT nama FROM users WHERE id = ? AND role = 'guru' LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $guru = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $nama_guru = $guru ? trim($guru['nama']) : 'Guru';
    if (empty($nama_guru)) $nama_guru = 'Guru';
    
    // Simpan ke session biar halaman lain bisa pakai juga
    $_SESSION['nama_lengkap'] = $nama_guru;
    
} catch (Exception $e) {
    $nama_guru = 'Guru';
}
// === AKHIR TAMBAHAN ===
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Guru - GrowEducation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
  :root {
    --secondary: #6BA4B8;
    --light: #D8E6ED;
    --dark: #2F3E46;
    --text: #2F3E46;
    --primary: #A7C7D9;
    --hover: #4D869C;
    --card-bg: #f8f5ee;
  }

  body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background-color: #ffffff;
    color: #333;
  }

  /* === HEADER TANPA NAVBAR === */
  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 30px;
    background-color: var(--primary);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: relative;
    z-index: 10;
  }

  header .logo img {
    height: 150px;
    margin: -50px;
    margin-left: 1px;
  }

  .header-right {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .header-right .welcome span {
    font-weight: 600;
    color: var(--dark);
  }

  .header-right small {
    color: var(--dark);
    opacity: 0.8;
  }

  .profile-circle {
    background-color: var(--secondary);
    border-radius: 50%;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    cursor: pointer;
    transition: background 0.3s;
  }

  .profile-circle:hover {
    background-color: var(--hover);
  }

  /* POPUP PROFIL */
  .profile-popup {
    position: absolute;
    top: 75px;
    right: 40px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(6px);
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    width: 180px;
    text-align: center;
    display: none;
    animation: fadeIn 0.3s ease;
    z-index: 100;
  }

  .profile-popup::before {
    content: "";
    position: absolute;
    top: -10px;
    right: 20px;
    width: 15px;
    height: 15px;
    background: white;
    transform: rotate(45deg);
  }

  .popup-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
  }

  .profile-icon {
    font-size: 50px;
    color: var(--secondary);
  }

  .logout-btn {
    background-color: var(--secondary);
    color: white;
    border: none;
    border-radius: 6px;
    padding: 6px 14px;
    cursor: pointer;
    font-weight: 500;
  }

  .logout-btn:hover {
    background-color: var(--hover);
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(-10px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    display: none;
    z-index: 1;
  }

  /* MAIN */
  .main {
    text-align: center;
    padding: 60px 20px;
  }

  .main h1 {
    font-size: 2em;
    font-weight: 700;
    color: var(--dark);
  }

  .main p {
    color: #555;
    margin-bottom: 50px;
  }

  /* CARD */
  .cards {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 25px;
  }

  .top-row {
    display: flex;
    gap: 25px;
    justify-content: center;
  }

  .bottom-row {
    display: flex;
    justify-content: center;
  }

  .card {
    justify-content:center;
    background-color: var(--card-bg);
    display: flex;
    align-items: center;
    gap: 5px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    padding: 18px 25px;
    width: 280px;
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  }

  .card i {
    font-size: 35px;
    color: var(--hover);
  }

  .card h3 {
    font-size: 1.1em;
    margin: 0;
  }

  .card p {
    font-size: 0.9em;
    color: #555;
    margin: 0;
  }

  /* FOOTER */
  footer {
    background-color: var(--primary);
    color: var(--dark);
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    padding: 40px 20px;
  }

  .footer-logo img {
    width: 40px;
    height: 40px;
    transform: scale(4);
    transform-origin: 6px;
  }

  footer .left, footer .right {
    width: 300px;
    max-width: 90%;
  }

  .socials {
    margin-top: 10px;
    display: flex;
    gap: 10px;
  }

  .socials img {
    width: 22px;
    height: 22px;
    border-radius: 50%;
  }

  a {
    text-decoration: none;
    color: inherit;
  }

  .footer-bottom {
    text-align: center;
    padding: 10px;
    font-size: 0.85em;
    background-color: var(--primary);
    border-top: 1px solid #CBD7DD;
    color: var(--dark);
  }

  @media (max-width: 768px) {
    .top-row { flex-direction: column; }
    header .logo img { margin-left: -30px; }
  }
  </style>
</head>

<body>
  <!-- Overlay -->
  <div class="overlay" id="overlay"></div>

  <!-- HEADER -->
  <header>
    <div class="logo">
      <img src="ExploreIpa.png" alt="Logo">
    </div>

    <div class="header-right">
      <div class="welcome">
        <span>Selamat Datang</span><br>
        <small><?= htmlspecialchars($nama_guru) ?></small>
      </div>

      <!-- Lingkaran profil dengan huruf pertama nama guru -->
      <div class="profile-circle" id="profileBtn">
        <?= htmlspecialchars(strtoupper(substr($nama_guru, 0, 1))) ?>
      </div>

      <!-- Popup Profil -->
      <div class="profile-popup" id="profilePopup">
        <div class="popup-content">
          <i class="profile-icon bi bi-person-circle"></i>
          <p class="profile-name"><?= htmlspecialchars($nama_guru) ?></p>
          <small>Guru IPA</small>
          <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <!-- MAIN -->
  <main class="main">
    <h1>Selamat Datang, <?= htmlspecialchars($nama_guru) ?>!</h1>
    <p>Kelola materi, latihan, dan perkembangan siswa di sini</p>

    <div class="cards">
      <div class="top-row">
        <a href="kelola-materi.php">
          <div class="card">
            <i class="bi bi-book-fill"></i>
            <div>
              <h3>Kelola Materi</h3>
              <p>Hapus & Edit materi</p>
            </div>
          </div>
        </a>
        <a href="listlatihan.php">
          <div class="card">
            <i class="bi bi-pencil-square"></i>
            <div>
              <h3>Latihan Per Bab</h3>
              <p>Edit latihan soal</p>
            </div>
          </div>
        </a>
      </div>

      <div class="bottom-row">
        <a href="list_leaderboard.php">
          <div class="card">
            <i class="bi bi-trophy-fill"></i>
            <div>
              <h3>Leaderboard</h3>
              <p>Pantau nilai murid</p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="left">
      <div class="footer-logo">
        <img src="ExploreIpa.png" alt="Logo ExploreIPA">
      </div>
      <p>Tempat belajar IPA secara digital, interaktif, dan pastinya menyenangkan!.</p>
      <img src="smpn3.png" alt="Logo sekolah" width="70">
    </div>
    <div class="right">
      <h3>Kontak & Sosial Media</h3>
      <p>Phone: +62 812 3456 7890<br>Email: GrowEducation@gmail.com<br>Location: Jl. H. Hasan Basri</p>
      <div class="socials">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram">
        <img src="https://cdn-icons-png.flaticon.com/512/3046/3046126.png" alt="TikTok">
      </div>
    </div>
  </footer>

  <div class="footer-bottom">
    © 2025 GrowEducation
  </div>

  <script>
    const profileBtn = document.getElementById("profileBtn");
    const profilePopup = document.getElementById("profilePopup");
    const overlay = document.getElementById("overlay");

    profileBtn.addEventListener("click", () => {
      const visible = profilePopup.style.display === "block";
      profilePopup.style.display = visible ? "none" : "block";
      overlay.style.display = visible ? "none" : "block";
    });

    overlay.addEventListener("click", () => {
      profilePopup.style.display = "none";
      overlay.style.display = "none";
    });
  </script>
</body>
</html>