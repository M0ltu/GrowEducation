<?php
// upload-gambar.php — untuk TinyMCE upload gambar langsung ke assets/materi
$target_dir = "../assets/materi/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

if (isset($_FILES["file"])) {
    $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
    $new_name = "konten_" . time() . "_" . rand(1000,9999) . "." . $ext;
    $target_file = $target_dir . $new_name;

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        $url = "../assets/materi/" . $new_name;
        echo json_encode(['location' => $url]);
    } else {
        http_response_code(500);
    }
}
?>