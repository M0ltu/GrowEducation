<?php
session_start();

if (!isset($_GET['bab'])) die("BAB tidak ditemukan.");
$bab = intval($_GET['bab']);

// === SORTING ===
$sort_options = [
    'nilai_desc' => ['field' => 'latihan_nilai.nilai',       'order' => 'DESC'], // default
    'nilai_asc'  => ['field' => 'latihan_nilai.nilai',       'order' => 'ASC'],
    'nama_asc'   => ['field' => 'users.nama_lengkap',       'order' => 'ASC'],
    'nama_desc'  => ['field' => 'users.nama_lengkap',       'order' => 'DESC'],
];

$sort = $_GET['sort'] ?? 'nilai_desc';
$sort = array_key_exists($sort, $sort_options) ? $sort : 'nilai_desc';
$sort_config = $sort_options[$sort];

try {
    $db = new PDO("mysql:host=localhost;dbname=groweducation;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Query tanpa filter kelas sama sekali
$sql = "
    SELECT users.nama_lengkap, latihan_nilai.nilai
    FROM latihan_nilai
    JOIN users ON users.id = latihan_nilai.user_id
    WHERE latihan_nilai.bab_id = ?
    ORDER BY {$sort_config['field']} {$sort_config['order']}, latihan_nilai.nilai DESC
    LIMIT 100
";

$q = $db->prepare($sql);
$q->execute([$bab]);
$hasil = $q->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leaderboard Bab <?= $bab ?> | GrowEducation</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <style>
    :root{
      --primary:#A7C7D9;--secondary:#6BA4B8;--hover:#4D869C;--dark:#2F3E46;--light:#D8E6ED;
      --success:#27ae60;--warning:#f39c12;
    }
    body{font-family:'Poppins',sans-serif;background:var(--light);margin:0;padding:20px;color:var(--dark);}
    .container{max-width:1000px;margin:30px auto;background:white;padding:40px 30px;border-radius:22px;
      box-shadow:0 15px 50px rgba(0,0,0,0.15);}
    h1{text-align:center;font-size:2.8rem;color:var(--secondary);margin:10px 0 5px;}
    .subtitle{text-align:center;color:#666;margin-bottom:35px;font-size:1.1rem;}
    .header{text-align:center;margin-bottom:30px;}
    .logo{max-width:140px;margin-bottom:15px;}

    /* SORT ONLY */
    .sort-box{text-align:center;margin:30px 0;}
    .sort-box label{font-weight:600;margin-right:12px;color:var(--dark);}
    .sort-box select{
      padding:12px 20px;font-size:1.1em;border:2px solid #ddd;border-radius:12px;
      background:white;cursor:pointer;transition:0.3s;min-width:280px;
    }
    .sort-box select:focus{border-color:var(--secondary);outline:none;
      box-shadow:0 0 0 4px rgba(107,164,184,0.2);}

    table{width:100%;border-collapse:separate;border-spacing:0 12px;margin-top:20px;}
    th{background:var(--secondary);color:white;padding:18px 16px;font-size:1.15em;border-radius:12px 12px 0 0;}
    td{padding:18px 16px;background:#f8fcff;text-align:center;font-size:1.1em;border-radius:8px;}
    tr:hover td{background:#edf8ff;}
    .rank{font-size:2em;font-weight:bold;color:var(--warning);width:80px;}
    .nama{text-align:left !important;font-weight:600;}
    .nilai{font-size:1.8em;font-weight:bold;color:var(--success);}

    .btn-group{text-align:center;margin:35px 0;}
    .btn{
      display:inline-block;padding:14px 36px;margin:0 10px;border-radius:50px;text-decoration:none;
      font-weight:700;font-size:1.1em;transition:0.3s;box-shadow:0 6px 20px rgba(0,0,0,0.15);
    }
    .btn-back{background:#95a5a6;color:white;}
    .btn-pdf{background:var(--secondary);color:white;}
    .btn:hover{transform:translateY(-4px);opacity:0.95;}

    .empty{text-align:center;color:#e74c3c;font-size:1.6rem;margin:80px 0;}
    .footer{text-align:center;margin-top:60px;color:#888;font-size:0.95em;padding-top:20px;border-top:1px solid #eee;}

    @media print{
      body{background:white;padding:15px;}
      .no-print, .sort-box{display:none !important;}
      .container{box-shadow:none;padding:20px;max-width:none;}
      th{background:var(--secondary) !important;-webkit-print-color-adjust:exact;color-adjust:exact;}
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <img src="../assets/ExploreIpa.png" class="logo" alt="GrowEducation">
    <h1>LEADERBOARD</h1>
    <h2>Bab <?= $bab ?> • Latihan Soal IPA</h2>
    <p class="subtitle">Ranking Nilai Tertinggi Siswa</p>
  </div>

  <!-- HANYA SORTING -->
  <div class="sort-box no-print">
    <label for="sort">Urutkan berdasarkan:</label>
    <select id="sort" onchange="updateURL()">
      <option value="nilai_desc" <?= $sort==='nilai_desc'?'selected':'' ?>>Nilai Tertinggi → Terendah</option>
      <option value="nilai_asc"  <?= $sort==='nilai_asc'?'selected':'' ?>>Nilai Terendah → Tertinggi</option>
      <option value="nama_asc"   <?= $sort==='nama_asc'?'selected':'' ?>>Nama A → Z</option>
      <option value="nama_desc"  <?= $sort==='nama_desc'?'selected':'' ?>>Nama Z → A</option>
    </select>
  </div>

  <div class="btn-group no-print">
    <a href="list_leaderboard.php" class="btn btn-back">Kembali</a>
    <button onclick="window.print()" class="btn btn-pdf">Download PDF</button>
  </div>

  <?php if (empty($hasil)): ?>
    <p class="empty">Belum ada siswa yang mengerjakan latihan bab ini.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Rank</th>
          <th class="nama">Nama Siswa</th>
          <th>Nilai</th>
        </tr>
      </thead>
      <tbody>
        <?php $rank = 1; foreach ($hasil as $row): ?>
          <tr>
            <td class="rank">#<?= $rank++ ?></td>
            <td class="nama"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td class="nilai"><?= $row['nilai'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <div class="footer">
    Dicetak pada: <?= date('d F Y, H:i') ?> WIB • © 2025 GrowEducation – Belajar IPA Jadi Seru!
  </div>
</div>

<script>
function updateURL() {
  const url = new URL(window.location);
  const sort = document.getElementById('sort').value;

  if (sort === 'nilai_desc') {
    url.searchParams.delete('sort');
  } else {
    url.searchParams.set('sort', sort);
  }
  window.location = url;
}
</script>

</body>
</html>