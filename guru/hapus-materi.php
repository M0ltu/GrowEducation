<?php
session_start();

// Hanya guru yang boleh mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: ../login/login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: kelola-materi.php?status=hapus_gagal");
    exit();
}

$id = (int)$_GET['id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=groweducation", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ambil konten materi dulu (untuk hapus gambar/video yang diupload di paragraf)
    $stmt = $pdo->prepare("SELECT konten FROM materi WHERE id = ?");
    $stmt->execute([$id]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$materi) {
        header("Location: kelola-materi.php?status=tidak_ditemukan");
        exit();
    }

    // Hapus semua gambar dari konten (jika ada upload gambar di paragraf)
    if (!empty($materi['konten'])) {
        preg_match_all('/src=["\'](assets\/materi\/[^"\']+)["\']/i', $materi['konten'], $matches);
        foreach ($matches[1] as $img) {
            $path = "../" . $img;  // karena isi-materi.php berada di root
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    // Hapus record dari database
    $stmt = $pdo->prepare("DELETE FROM materi WHERE id = ?");
    $stmt->execute([$id]);

    // Redirect dengan pesan sukses
    header("Location: kelola-materi.php?status=hapus_sukses");
    exit();

} catch (Exception $e) {
    // Jika ada error apapun
    header("Location: kelola-materi.php?status=hapus_gagal");
    exit();
}
?>