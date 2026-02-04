<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

 $bab_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$bab_id) die("Bab tidak ditemukan");

// Info bab
 $bab = $db->query("SELECT judul, gambar FROM latihan_bab WHERE id = $bab_id")->fetch(PDO::FETCH_ASSOC);
if (!$bab) die("Bab tidak ditemukan");
 $judul_bab = $bab['judul'];
 $cover = !empty($bab['gambar']) ? "../guru/" . $bab['gambar'] : "../assets/default-cover.jpg";

// Ambil soal
 $q = $db->prepare("SELECT * FROM latihan_soal WHERE bab_id = ? ORDER BY nomor_soal ASC, id ASC");
 $q->execute([$bab_id]);
 $soal = $q->fetchAll(PDO::FETCH_ASSOC);
if (empty($soal)) die("Belum ada soal untuk bab ini.");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Latihan - <?= htmlspecialchars($judul_bab) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{--primary:#A7C7D9;--secondary:#6BA4B8;--accent:#4D869C;--success:#27ae60;--danger:#e74c3c;--warning:#f39c12;--dark:#2F3E46;--light:#f8fcff;}
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#A7C7D9,#D8E6ED);color:var(--dark);min-height:100vh;}
    header{background:var(--secondary);color:white;text-align:center;padding:20px;font-size:1.8rem;font-weight:700;box-shadow:0 4px 15px rgba(0,0,0,.2);}
    main{display:flex;flex-wrap:wrap;gap:20px;max-width:1200px;margin:30px auto;padding:20px;}
    .question-section{flex:1;min-width:300px;background:white;border-radius:20px;padding:30px;box-shadow:0 15px 40px rgba(0,0,0,.15);}
    .question-header{margin-bottom:20px;font-size:1.4rem;color:var(--accent);font-weight:600;}
    .question-image{text-align:center;margin:20px 0;}
    .question-image img{max-width:100%;max-height:300px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.1);}
    .question-text{font-size:1.3rem;line-height:1.7;margin:25px 0;padding:20px;background:#f8fcff;border-radius:12px;border-left:5px solid var(--secondary);}
    .option{display:block;margin:14px 0;padding:16px;background:var(--light);border-radius:12px;cursor:pointer;transition:.3s;border:2px solid transparent;}
    .option:hover{background:#edf8ff;}
    .option input[type=radio]{margin-right:12px;transform:scale(1.3);}
    .navigation-buttons{display:flex;justify-content:space-between;align-items:center;margin-top:40px;flex-wrap:wrap;gap:15px;}
    .nav-btn{padding:14px 28px;background:var(--secondary);color:white;border:none;border-radius:50px;font-size:1.1rem;cursor:pointer;transition:.3s;}
    .nav-btn:hover{background:var(--accent);transform:translateY(-3px);}
    .nav-btn:disabled{background:#95a5a6;cursor:not-allowed;}
    #questionNumber{font-size:1.8rem;font-weight:bold;color:var(--warning);}
    .sidebar{width:280px;background:white;border-radius:20px;padding:25px;box-shadow:0 15px 40px rgba(0,0,0,.15);align-self:start;}
    .numbers{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:30px;}
    .nav-number{width:44px;height:44px;border:2px solid #ddd;background:white;border-radius:50%;font-weight:bold;cursor:pointer;transition:.3s;}
    .nav-number.current{background:var(--secondary);color:white;border-color:var(--secondary);}
    .nav-number.answered{background:var(--success);color:white;border-color:var(--success);}
    .submit-btn{width:100%;padding:16px;background:var(--success);color:white;border:none;border-radius:50px;font-size:1.3rem;font-weight:700;cursor:pointer;transition:.3s;}
    .submit-btn:hover{background:#219653;transform:translateY(-4px);box-shadow:0 10px 25px rgba(39,174,96,.4);}
    @media(max-width:768px){main{flex-direction:column;}.sidebar{width:100%;}.numbers{grid-template-columns:repeat(6,1fr);}}
  </style>
</head>
<body>

<header>
  Latihan Soal — <?= htmlspecialchars($judul_bab) ?>
</header>

<main>
  <section class="question-section">
    <div class="question-header" id="questionTitle"></div>
    <div class="question-image" id="questionImage" style="display:none;">
      <img id="soalGambar" src="" alt="Gambar Soal">
    </div>
    <div class="question-text" id="questionText"></div>
    <div id="optionsContainer"></div>

    <div class="navigation-buttons">
      <button class="nav-btn" id="prevBtn">Sebelumnya</button>
      <span id="questionNumber">1</span>
      <button class="nav-btn" id="nextBtn">Selanjutnya</button>
    </div>
  </section>

  <aside class="sidebar">
    <div class="question-nav">
      <h4>Navigasi Soal</h4>
      <div class="numbers" id="questionNumbers"></div>
    </div>
    <button class="submit-btn" id="collectBtn">Kumpulkan Jawaban</button>
  </aside>
</main>

<!-- Form untuk submit jawaban (hanya sebagai referensi untuk data) -->
<form id="hiddenForm" action="save_nilai.php" method="POST" style="display:none">
  <input type="hidden" name="bab_id" value="<?= $bab_id ?>">
  <input type="hidden" name="auto_submit" value="1">
</form>

<!-- =========================================================== -->
<!--                     KODE JAVASCRIPT                         -->
<!-- =========================================================== -->
<script>
const soal = <?= json_encode($soal, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
let currentIndex = 0;
const answers = {};
let isSubmitting = false; // Flag untuk mencegah submit ganda

const els = {
  title: document.getElementById("questionTitle"),
  text: document.getElementById("questionText"),
  imgDiv: document.getElementById("questionImage"),
  img: document.getElementById("soalGambar"),
  opts: document.getElementById("optionsContainer"),
  num: document.getElementById("questionNumber"),
  prev: document.getElementById("prevBtn"),
  next: document.getElementById("nextBtn"),
  nav: document.getElementById("questionNumbers"),
  collect: document.getElementById("collectBtn"), // Kunci adalah 'collect'
  form: document.getElementById("hiddenForm")
};

// Buat tombol angka navigasi
soal.forEach((_,i)=>{
  const b = document.createElement("button");
  b.textContent = i+1;
  b.type = "button";
  b.className = "nav-number";
  b.onclick = ()=>showQuestion(i);
  els.nav.appendChild(b);
});
const navBtns = els.nav.querySelectorAll(".nav-number");

function showQuestion(i){
  if (isSubmitting) return; // Jangan tampilkan soal baru jika sudah submit

  currentIndex = i;
  const s = soal[i];
  els.title.innerHTML = `<strong>Soal ${i+1}</strong> dari ${soal.length}`;
  els.text.textContent = s.pertanyaan || s.soal || "Tidak ada teks soal";

  // Tampilkan gambar jika ada
  if (s.gambar && s.gambar.trim()) {
    els.img.src = "../guru/" + s.gambar;
    els.imgDiv.style.display = "block";
  } else {
    els.imgDiv.style.display = "none";
  }

  // Tampilkan opsi jawaban
  let html = '';
  ['a','b','c','d','e'].forEach(l=>{
    const teks = s[`pilihan_${l}`] || s[`opsi_${l}`] || s[l] || "";
    if (teks.trim()) {
      const checked = answers[s.id] === l.toUpperCase() ? "checked" : "";
      html += `<label class="option">
        <input type="radio" name="soal_${s.id}" value="${l.toUpperCase()}" ${checked}>
        <span>${l.toUpperCase()}. ${escape(teks)}</span>
      </label>`;
    }
  });
  els.opts.innerHTML = html;

  // Tambahkan event listener untuk menyimpan jawaban
  // PERBAIKAN: Selector 'input[type=radio"]' diubah menjadi 'input[type="radio"]'
  els.opts.querySelectorAll('input[type="radio"]').forEach(r=>{
    r.onchange = ()=> {
      answers[s.id] = r.value;
      updateNav();
    };
  });

  // Update tampilan navigasi
  navBtns.forEach((b,j)=>{ 
    b.classList.toggle("current", j===i);
    b.classList.toggle("answered", !!answers[soal[j].id]);
  });

  els.num.textContent = i+1;
  els.prev.disabled = i===0;
  els.next.disabled = i===soal.length-1;
}

function updateNav(){
  navBtns.forEach((b,j)=> b.classList.toggle("answered", !!answers[soal[j].id]));
}

// Navigasi soal
els.prev.onclick = () => { if(currentIndex>0) showQuestion(currentIndex-1); };
els.next.onclick = () => { if(currentIndex<soal.length-1) showQuestion(currentIndex+1); };

// Tombol kumpulkan jawaban manual
els.collect.onclick = () => {
  if (Object.keys(answers).length === 0 && !confirm("Kamu belum menjawab apa-apa. Tetap kumpulkan?")) return;
  submitAnswers();
};

// FUNGSI SUBMIT MENGGUNAKAN AJAX (FETCH) UNTUK MENCEGAH USER "STUCK"
async function submitAnswers() {
  if (isSubmitting) return;
  isSubmitting = true;

  // Nonaktifkan UI agar tidak bisa diinteraksikan lagi
  document.body.style.pointerEvents = 'none';
  // PERBAIKAN: 'els.collectBtn' diubah menjadi 'els.collect'
  els.collect.textContent = "Mengumpulkan...";

  // Siapkan data untuk dikirim
  const formData = new FormData();
  formData.append('bab_id', '<?= $bab_id ?>');
  formData.append('auto_submit', '1');
  for (const id in answers) {
    formData.append(`jawaban[${id}]`, answers[id]);
  }

  try {
    const response = await fetch('save_nilai.php', {
      method: 'POST',
      body: formData
    });

    // Harapkan respons JSON dari server
    const result = await response.json();

    if (result.success) {
      // Jika sukses, redirect ke halaman hasil
      window.location.href = 'hasil_latihan.php'; // Ganti dengan URL halaman hasil Anda
    } else {
      // Jika gagal, tampilkan pesan error dan kembalikan UI
      alert("Gagal mengumpulkan jawaban: " + result.message);
      isSubmitting = false;
      document.body.style.pointerEvents = 'auto';
      // PERBAIKAN: 'els.collectBtn' diubah menjadi 'els.collect'
      els.collect.textContent = "Kumpulkan Jawaban";
    }

  } catch (error) {
    console.error('Submission failed:', error);
    alert("Terjadi kesalahan jaringan. Silakan coba lagi.");
    isSubmitting = false;
    document.body.style.pointerEvents = 'auto';
    // PERBAIKAN: 'els.collectBtn' diubah menjadi 'els.collect'
    els.collect.textContent = "Kumpulkan Jawaban";
  }
}

// --- LOGIKA KEAMANAN LATIHAN ---

// 1. Cegah navigasi keluar (tutup tab, back button). 
// Ini akan menampilkan dialog konfirmasi BAWAAN BROWSER.
window.addEventListener('beforeunload', function(e) {
  if (!isSubmitting) {
    const confirmationMessage = 'Perubahan yang Anda buat mungkin tidak akan disimpan.';
    e.returnValue = confirmationMessage;
    return confirmationMessage;
  }
});

// 2. Deteksi jika tab tidak aktif dan LANGSUNG kumpulkan jawaban.
// TIDAK ADA PERINGATAN.
document.addEventListener('visibilitychange', function() {
  if (document.visibilityState === 'hidden' && !isSubmitting) {
    submitAnswers();
  }
});

function escape(t){ const d=document.createElement("div"); d.textContent=t; return d.innerHTML; }

// Tampilkan soal pertama saat halaman dimuat
showQuestion(0);
</script>
</body>
</html>