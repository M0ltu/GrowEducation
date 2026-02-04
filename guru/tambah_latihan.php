<?php
session_start();

// === KONEKSI DATABASE ===
$host = 'localhost'; $db = 'groweducation'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

$pesan = '';

// === PROSES SIMPAN LATIHAN + SOAL ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_semua'])) {
    $judul     = trim($_POST['judul'] ?? '');
    $instruksi = trim($_POST['instruksi'] ?? '');
    $deadline  = $_POST['deadline'] ?: null;
    $catatan   = trim($_POST['catatan'] ?? '');

    if ($judul && $instruksi) {
        // Simpan bab latihan
        $stmt = $pdo->prepare("INSERT INTO latihan_bab (judul, instruksi, deadline, catatan) VALUES (?, ?, ?, ?)");
        $stmt->execute([$judul, $instruksi, $deadline, $catatan]);
        $bab_id = $pdo->lastInsertId();

        // Simpan soal-soal
        foreach ($_POST['soal'] as $i => $pertanyaan) {
            if (trim($pertanyaan) === '') continue;

            $gambar_soal = null;
            if (!empty($_FILES['gambar_soal']['name'][$i]) && $_FILES['gambar_soal']['error'][$i] === 0) {
                $ext = pathinfo($_FILES['gambar_soal']['name'][$i], PATHINFO_EXTENSION);
                $nama = 'soal_' . $bab_id . '_' . ($i+1) . '.' . strtolower($ext);
                $tujuan = 'uploads/' . $nama;
                if (!is_dir('uploads')) mkdir('uploads', 0755,true);
                if (move_uploaded_file($_FILES['gambar_soal']['tmp_name'][$i], $tujuan)) {
                    $gambar_soal = $nama;
                }
            }

            $kunci = $_POST['kunci_pg'][$i] ?? '';

            $stmt = $pdo->prepare("INSERT INTO latihan_soal 
                (bab_id, nomor_soal, pertanyaan, gambar_soal, tipe_soal, 
                 pilihan_a, pilihan_b, pilihan_c, pilihan_d, pilihan_e, kunci_jawaban) 
                VALUES (?, ?, ?, ?, 'pg', ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $bab_id, $i+1, $pertanyaan, $gambar_soal,
                $_POST['pilihan_a'][$i] ?? '',
                $_POST['pilihan_b'][$i] ?? '',
                $_POST['pilihan_c'][$i] ?? '',
                $_POST['pilihan_d'][$i] ?? '',
                $_POST['pilihan_e'][$i] ?? '',
                $kunci
            ]);
        }

        $pesan = "<div style='background:#d4CAF50;color:white;padding:18px;border-radius:10px;margin:20px 0;text-align:center;font-weight:bold;'>
                    Latihan <strong>$judul</strong> + semua soal berhasil disimpan!
                  </div>";
    } else {
        $pesan = "<div style='background:#f44336;color:white;padding:18px;border-radius:10px;margin:20px 0;text-align:center;'>
                    Judul dan instruksi wajib diisi!
                  </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Latihan Baru - GrowEducation</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--primary:#A7C7D9;--secondary:#6BA4B8;--light:#D8E6ED;--hover:#4D869C;--text:#2F3E46;--white:#fff;--danger:#e74c3c;--success:#27ae60;}
body{font-family:"Poppins",sans-serif;background:var(--light);color:var(--text);margin:0;}
header{display:flex;align-items:center;padding:0.8rem 1rem;background:var(--primary);box-shadow:0 2px 5px rgba(0,0,0,0.1);position:fixed;width:100%;top:0;z-index:1000;}
header a{color:var(--text);font-size:1.5rem;margin-right:1rem;text-decoration:none;}
.container{padding:100px 2rem 2rem;display:flex;gap:1.5rem;flex-wrap:wrap;}
.sidebar{background:var(--white);border:1px solid #ccc;padding:1rem;width:220px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.sidebar h3{text-align:center;margin-bottom:1rem;}
.sidebar ul{list-style:none;padding:0;}
.sidebar li{background:var(--primary);margin:0.4rem 0;padding:0.6rem;text-align:center;border-radius:6px;cursor:pointer;transition:0.2s;}
.sidebar li:hover,.sidebar li.active{background:var(--secondary);color:#fff;}
.content{background:var(--white);border:1px solid #ccc;flex:1;max-width:800px;padding:2rem;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
.content h2{text-align:center;background:var(--primary);padding:0.9rem;border-radius:8px;margin-bottom:1.5rem;color:white;}
label{display:block;font-weight:600;margin:15px 0 6px;}
input,textarea,select{width:100%;padding:10px;border:1px solid #aaa;border-radius:6px;font-family:inherit;}
textarea{height:90px;resize:vertical;}
.soal-block{background:#f9f9f9;padding:25px;margin:30px 0;border-radius:12px;position:relative;border:1px solid #eee solid;box-shadow:0 2px 8px rgba(0,0,0,0.05);}
.hapus-soal{
    position:absolute;top:12px;right:12px;width:38px;height:38px;
    background:#fff;border:2.5px solid var(--danger);color:var(--danger);
    border-radius:50%;display:flex;align-items:center;justify-content:center;
    cursor:pointer;font-size:1.2rem;transition:all .3s;box-shadow:0 2px 8px rgba(231,76,60,.3);
}
.hapus-soal:hover{background:var(--danger);color:white;transform:scale(1.12);}
button{background:var(--secondary);color:white;border:none;padding:15px;font-size:16px;font-weight:bold;cursor:pointer;border-radius:8px;width:100%;margin-top:30px;transition:0.3s;}
button:hover{background:var(--hover);}
.tambah-soal-btn{background:var(--success)!important;margin:35px 0;padding:18px;font-size:1.1rem;}
@media (max-width:768px){.container{flex-direction:column;padding-top:120px;}.sidebar{width:100%;}}
</style>
</head>
<body>

<header>
  <a href="listlatihan.php">Back</a>
  <h4>BUAT LATIHAN BARU</h4>
</header>

<main class="container">
  <section class="sidebar">
    <h3>Navigasi Soal</h3>
    <ul id="daftar-nomor">
      <li class="active">Deskripsi Latihan</li>
    </ul>
  </section>

  <section class="content">
    <h2>Buat Latihan Baru & Tambah Soal Pilihan Ganda</h2>
    <?php if ($pesan) echo $pesan; ?>

    <form method="POST" enctype="multipart/form-data">
      <label>Judul Latihan *</label>
      <input type="text" name="judul" placeholder="Contoh: LATIHAN BAB 6 - Ekosistem" required>

      <label>Instruksi untuk Siswa *</label>
      <textarea name="instruksi" required placeholder="Tuliskan petunjuk pengerjaan...">Kerjakan latihan ini dengan jujur sesuai pemahaman kamu. Selamat mengerjakan!</textarea>

      <label>Catatan (Opsional)</label>
      <input type="text" name="catatan" placeholder="Contoh: Dilarang membuka buku atau internet">

      <label>Deadline (Opsional)</label>
      <input type="date" name="deadline">

      <hr style="margin:40px 0;border:1px dashed #ccc;">

      <h3 style="text-align:center;color:var(--secondary);margin:25px 0;">Daftar Soal Pilihan Ganda</h3>
      <div id="daftar-soal"></div>

      <button type="button" class="tambah-soal-btn" onclick="tambahSoal()">
        + Tambah Soal Baru
      </button>

      <button type="submit" name="simpan_semua" style="background:#27ae60;font-size:1.3rem;padding:20px;">
        SIMPAN LATIHAN & SEMUA SOAL
      </button>
    </form>
  </section>
</main>

<script>
let soalCount = 0;
const sidebarItems = []; // untuk menyimpan referensi <li> di sidebar

function tambahSoal() {
    soalCount++;
    const nomor = soalCount;

    const block = document.createElement('div');
    block.className = "soal-block";
    block.innerHTML = `
        <div class="hapus-soal" onclick="hapusSoal(this)" title="Hapus soal">
            <i class="fas fa-trash-alt"></i>
        </div>

        <h4 style="margin:0 0 18px;color:#6BA4B8;">Soal ${nomor}</h4>

        <label>Pertanyaan *</label>
        <textarea name="soal[]" rows="4" required placeholder="Tuliskan pertanyaan di sini..."></textarea>

        <label>Gambar Soal (Opsional)</label>
        <input type="file" name="gambar_soal[]" accept="image/*">

        <label>Pilihan A *</label>
        <input type="text" name="pilihan_a[]" required placeholder="Isi pilihan A">

        <label>Pilihan B *</label>
        <input type="text" name="pilihan_b[]" required placeholder="Isi pilihan B">

        <label>Pilihan C *</label>
        <input type="text" name="pilihan_c[]" required placeholder="Isi pilihan C">

        <label>Pilihan D *</label>
        <input type="text" name="pilihan_d[]" required placeholder="Isi pilihan D">

        <label>Pilihan E (Opsional)</label>
        <input type="text" name="pilihan_e[]" placeholder="Isi pilihan E (bisa dikosongkan)">

        <label>Kunci Jawaban *</label>
        <select name="kunci_pg[]" required style="padding:12px;font-size:1rem;">
            <option value="">-- Pilih Jawaban Benar --</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
            <option value="E">E</option>
        </select>
    `;

    document.getElementById("daftar-soal").appendChild(block);

    // Tambah ke sidebar
    const li = document.createElement("li");
    li.textContent = nomor;
    li.onclick = () => block.scrollIntoView({behavior:'smooth', block:'center'});
    document.getElementById("daftar-nomor").appendChild(li);

    // Simpan referensi
    sidebarItems.push(li);
}

function hapusSoal(btn) {
    if (!confirm("Hapus soal ini?")) return;

    const block = btn.parentElement;
    const index = Array.from(block.parentNode.children).indexOf(block);

    // Hapus blok soal
    block.remove();

    // Hapus item sidebar yang sesuai
    if (sidebarItems[index]) {
        sidebarItems[index].remove();
        sidebarItems.splice(index, 1);
    }

    // Update nomor soal & sidebar
    document.querySelectorAll('.soal-block').forEach((soal, i) => {
        soal.querySelector('h4').textContent = `Soal ${i + 1}`;
        sidebarItems[i].textContent = i + 1;
    });

    soalCount = document.querySelectorAll('.soal-block').length;
}

// Mulai dengan 1 soal
tambahSoal();
</script>

</body>
</html>