<?php
session_start();
require_once 'koneksi.php';

// Set header untuk memberitahu browser bahwa respons ini adalah JSON
header('Content-Type: application/json');

// Fungsi bantuan untuk mengirim respons JSON dan menghentikan skrip
function send_json_response($data, $status_code = 200) {
    http_response_code($status_code);
    echo json_encode($data);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    send_json_response(['success' => false, 'message' => 'Akses ditolak.'], 401); // 401 Unauthorized
}

 $user_id = $_SESSION['user_id'];
 $bab_id  = $_POST['bab_id'] ?? 0;
 $jawaban = $_POST['jawaban'] ?? [];

try {
    // Ambil semua soal + kunci jawaban
    $stmt = $db->prepare("SELECT id, kunci_jawaban FROM latihan_soal WHERE bab_id = ?");
    $stmt->execute([$bab_id]);
    $daftar_soal = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => kunci

    $benar = 0;
    $salah = [];

    foreach ($daftar_soal as $id => $kunci) {
        $jawab_user = $jawaban[$id] ?? '';
        if ($jawab_user === $kunci) {
            $benar++;
        } else {
            $salah[] = [
                'soal_id' => $id,
                'jawaban_user' => $jawab_user ?: '(kosong)',
                'kunci' => $kunci
            ];
        }
    }

    $total = count($daftar_soal);
    $nilai = $total > 0 ? round(($benar / $total) * 100) : 0;

    // Simpan / update nilai ke database
    $check = $db->prepare("SELECT id FROM latihan_nilai WHERE user_id = ? AND bab_id = ?");
    $check->execute([$user_id, $bab_id]);
    if ($check->rowCount() == 0) {
        $db->prepare("INSERT INTO latihan_nilai (user_id, bab_id, nilai) VALUES (?,?,?)")
           ->execute([$user_id, $bab_id, $nilai]);
    } else {
        $db->prepare("UPDATE latihan_nilai SET nilai = ? WHERE user_id = ? AND bab_id = ?")
           ->execute([$nilai, $user_id, $bab_id]);
    }

    // Simpan daftar salah dan info ke session agar bisa ditampilkan di halaman hasil
    $_SESSION['hasil_salah'] = $salah;
    $_SESSION['hasil_info'] = [
        'nilai' => $nilai,
        'benar' => $benar,
        'total' => $total,
        'bab_id' => $bab_id
    ];

    // **PERUBAHAN UTAMA**: Tidak lagi redirect, tapi kirim respons sukses dalam format JSON
    send_json_response(['success' => true, 'message' => 'Nilai berhasil disimpan.']);

} catch (PDOException $e) {
    // Jika terjadi error database, kirim respons error
    // error_log($e->getMessage()); // Opsional: catat error ke log server
    send_json_response(['success' => false, 'message' => 'Terjadi kesalahan pada database.'], 500); // 500 Internal Server Error
}
?>