<?php
declare(strict_types=1);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["upload"])) {
    // Pastikan berkas benar-benar terunggah tanpa error
    if (!isset($_FILES["berkas"]) || $_FILES["berkas"]["error"] !== UPLOAD_ERR_OK) {
        echo "Gagal mengunggah berkas atau belum ada berkas yang dipilih.";
        exit();
    }

    $filename = $_FILES["berkas"]["name"];
    $filesize = $_FILES["berkas"]["size"];
    $tmpName = $_FILES["berkas"]["tmp_name"];

    // Deteksi tipe MIME asli dari isi file (lebih aman daripada $_FILES["berkas"]["type"])
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $filetype = finfo_file($finfo, $tmpName);
    finfo_close($finfo);

    echo "Nama File: " . htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "Ukuran File: " . number_format($filesize / 1024, 2) . " KB (" . $filesize . " bytes)<br>";
    echo "Jenis File (MIME Asli): " . htmlspecialchars((string) $filetype, ENT_QUOTES, 'UTF-8') . "<br>";
} else {
    echo "Akses tidak valid.";
}