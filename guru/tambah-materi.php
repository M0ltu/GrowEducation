<?php
session_start();

// Proteksi guru
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: ../login/login.php");
    exit();
}

// Ambil nama guru dari database (lebih akurat)
$nama_guru = "Guru";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT nama FROM users WHERE id = ? AND role = 'guru' LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $nama_guru = trim($row['nama']) ?: "Guru";
    }
} catch (Exception $e) {
    $nama_guru = $_SESSION['nama'] ?? 'Guru';
}

$success = $error = "";
$upload_dir = "../assets/materi/";
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bab    = trim($_POST['bab'] ?? '');
    $urutan = (int)($_POST['urutan'] ?? 1);
    $judul  = trim($_POST['judul'] ?? '');

    if (empty($bab) || empty($judul)) {
        $error = "Bab dan Judul wajib diisi!";
    } else {
        $konten_final = "";

        $paragraf_list = $_POST['paragraf'] ?? [];
        $total_paragraf = count($paragraf_list);

        for ($i = 0; $i < $total_paragraf; $i++) {
            $teks = trim($paragraf_list[$i] ?? '');
            if ($teks === "") continue;

            $konten_final .= "<p>$teks</p>";

            // === UPLOAD GAMBAR ===
            if (isset($_FILES['gambar_paragraf']) 
                && $_FILES['gambar_paragraf']['error'][$i] === UPLOAD_ERR_OK
                && $_FILES['gambar_paragraf']['size'][$i] > 0) {

                $file_tmp  = $_FILES['gambar_paragraf']['tmp_name'][$i];
                $file_name = $_FILES['gambar_paragraf']['name'][$i];
                $file_size = $_FILES['gambar_paragraf']['size'][$i];

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = finfo_file($finfo, $file_tmp);
                finfo_close($finfo);

                $allowed = ['image/jpeg','image/jpg','image/png','image/gif','image/webp'];
                if (in_array($mime, $allowed) && $file_size <= 5*1024*1024) {
                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $nama_baru = "materi_" . time() . "_" . uniqid() . "." . $ext;
                    $tujuan = $upload_dir . $nama_baru;

                    if (move_uploaded_file($file_tmp, $tujuan)) {
                        $url = "../assets/materi/" . $nama_baru;
                        $konten_final .= "<div style='text-align:center;margin:40px 0;'>
                            <img src='$url' alt='Gambar materi' style='max-width:100%;height:auto;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.18);'>
                        </div>";
                    }
                }
            }

            // === VIDEO YOUTUBE ===
            $video = trim($_POST['video_youtube'][$i] ?? '');
            if ($video !== "") {
                if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\?\/]+)/i', $video, $m)) {
                    $video_id = $m[1];
                    $kontenbed = "https://www.youtube.com/embed/$video_id";
                    $konten_final .= "<div style='text-align:center;margin:50px 0;position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:16px;box-shadow:0 12px 35px rgba(0,0,0,0.2);'>
                        <iframe src='$enbed' style='position:absolute;top:0;left:0;width:100%;height:100%;border:0;' 
                                allowfullscreen loading='lazy'></iframe>
                    </div>";
                }
            }
        }

        if ($konten_final === "") {
            $error = "Minimal isi satu paragraf!";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO materi (bab, urutan, judul, konten) VALUES (?, ?, ?, ?)");
                $stmt->execute([$bab, $urutan, $judul, $konten_final]);
                $success = "Materi berhasil disimpan!";
            } catch (Exception $e) {
                $error = "Gagal simpan: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Materi Baru | GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{--primary:#A7C7D9;--secondary:#6BA4B8;--hover:#4D869C;--dark:#2F3E46;--light:#D8E6ED;--success:#27ae60;--danger:#e74c3c;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Poppins',sans-serif;background:var(--light);color:var(--dark);line-height:1.7;}
    
    header{
      background:var(--primary);padding:15px 20px;display:flex;justify-content:space-between;
      align-items:center;position:fixed;top:0;width:100%;z-index:1000;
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

    .container{
      max-width:1000px;margin:110px auto 80px;background:white;padding:40px;
      border-radius:20px;box-shadow:0 12px 40px rgba(0,0,0,0.12);
    }
    h2{text-align:center;color:var(--dark);font-size:2.4em;margin-bottom:30px;}
    
    label{display:block;margin:20px 0 8px;font-weight:600;color:var(--dark);}
    input,select,textarea{
      width:100%;padding:14px 16px;border:2px solid #ddd;border-radius:12px;
      font-size:1em;transition:0.3s;font-family:'Poppins',sans-serif;
    }
    input:focus,textarea:focus,select:focus{
      border-color:var(--secondary);outline:none;box-shadow:0 0 0 4px rgba(107,164,184,0.2);
    }
    textarea{min-height:130px;resize:vertical;}

    .paragraf-item{
      background:#f8f9fa;border:2px dashed #ccc;border-radius:16px;
      padding:25px;margin-bottom:25px;position:relative;transition:0.3s;
    }
    .paragraf-item:hover{border-color:var(--secondary);background:#f5faff;}

    .hapus-paragraf{
      position:absolute;top:10px;right:10px;background:var(--danger);color:white;
      width:38px;height:38px;border-radius:50%;display:flex;align-items:center;
      justify-content:center;cursor:pointer;font-size:20px;box-shadow:0 4px 12px rgba(231,76,60,0.3);
    }
    .hapus-paragraf:hover{background:#c0392b;transform:scale(1.1);}

    .btn-tambah-paragraf{
      background:var(--secondary);color:white;padding:14px 32px;border:none;
      border-radius:12px;cursor:pointer;font-weight:600;font-size:1.1em;
      transition:0.3s;box-shadow:0 6px 20px rgba(107,164,184,0.3);
    }
    .btn-tambah-paragraf:hover{background:var(--hover);transform:translateY(-3px);}

    .btn-submit{
      background:var(--success);color:white;padding:16px 50px;border:none;
      border-radius:12px;cursor:pointer;font-weight:700;font-size:1.2em;
      transition:0.3s;margin-top:30px;
    }
    .btn-submit:hover{background:#219653;transform:scale(1.05);}

    .btn-back{
      background:#95a5a6;color:white;padding:16px 30px;border-radius:12px;
      text-decoration:none;margin-left:15px;display:inline-block;
    }

    .alert{
      padding:20px;border-radius:12px;margin:25px 0;text-align:center;
      font-weight:600;font-size:1.1em;
    }
    .alert-success{background:#d5f4e6;color:#27ae60;border:2px solid #a8e6cf;}
    .alert-error{background:#fadbd8;color:#c0392b;border:2px solid #f5b7b1;}

    .overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:100;}
  </style>
</style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
  <div class="logo">
    <img src="ExploreIpa.png" alt="Logo">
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

<div class="container">
  <h2>Tambah Materi Baru</h2>

  <?php if ($success): ?>
    <div class="alert alert-success">
      <?= $success ?><br><br>
      <a href="kelola-materi.php" style="color:var(--secondary);font-weight:600;text-decoration:underline;">Kembali ke Kelola Materi</a>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" id="formMateri">
    <div>
      <label>Bab</label>
      <select name="bab" required>
        <option value="">-- Pilih Bab --</option>
        <?php for($i=1;$i<=20;$i++): ?>
          <option value="<?= $i ?>" <?= (isset($_POST['bab']) && $_POST['bab']==$i)?'selected':'' ?>>
            Bab <?= $i ?>
          </option>
        <?php endfor; ?>
      </select>
    </div>

    <div>
      <label>Urutan</label>
      <input type="number" name="urutan" min="1" value="<?= $_POST['urutan'] ?? '1' ?>" required>
    </div>

    <div>
      <label>Judul Materi</label>
      <input type="text" name="judul" value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>" required 
             placeholder="Contoh: Sistem Pencernaan Manusia">
    </div>

    <hr style="margin:50px 0;border:none;border-top:4px dashed #ddd;">

    <h3 style="text-align:center;margin:center;margin-bottom:35px;color:var(--secondary);font-size:1.8em;">
      Isi Materi
    </h3>

    <div id="daftar-paragraf">
      <div class="paragraf-item">
        <span class="hapus-paragraf" onclick="hapusParagraf(this)" style="display:none;">×</span>
        <textarea name="paragraf[]" placeholder="Tulis paragraf pertama di sini..." required></textarea>
        <label style="margin-top:18px;color:#555;font-weight:500;">Gambar (opsional, maks 5MB)</label>
        <input type="file" name="gambar_paragraf[]" accept="image/*">
        <label style="margin-top:20px;color:#555;font-weight:500;">Video YouTube (opsional)</label>
        <input type="url" name="video_youtube[]" placeholder="https://youtu.be/abc123">
      </div>
    </div>

    <div style="text-align:center;margin:45px 0;">
      <button type="button" class="btn-tambah-paragraf" onclick="tambahParagraf()">
        Tambah Paragraf Baru
      </button>
    </div>

    <div style="text-align:center;">
      <button type="submit" class="btn-submit">Simpan Materi</button>
      <a href="kelola-materi.php" class="btn-back">Batal</a>
    </div>
  </form>
</div>

<script>
let count = 1;

function tambahParagraf() {
    count++;
    const div = document.createElement('div');
    div.className = 'paragraf-item';
    div.innerHTML = `
        <span class="hapus-paragraf" onclick="hapusParagraf(this)">×</span>
        <textarea name="paragraf[]" placeholder="Tulis paragraf di sini..." required></textarea>
        <label style="margin-top:18px;color:#555;font-weight:500;">Gambar (opsional)</label>
        <input type="file" name="gambar_paragraf[]" accept="image/*">
        <label style="margin-top:20px;color:#555;font-weight:500;">Video YouTube (opsional)</label>
        <input type="url" name="video_youtube[]" placeholder="https://youtu.be/...">
    `;
    document.getElementById('daftar-paragraf').appendChild(div);
    updateDeleteButtons();
}

function hapusParagraf(el) {
    el.parentElement.remove();
    updateDeleteButtons();
}

function updateDeleteButtons() {
    const items = document.querySelectorAll('.paragraf-item');
    document.querySelectorAll('.hapus-paragraf').forEach(btn => {
        btn.style.display = items.length > 1 ? 'flex' : 'none';
    });
}

updateDeleteButtons();

// Profil popup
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