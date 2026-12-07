<?php
// proses_registrasi.php
declare(strict_types=1);
require_once "koneksi.php";
require_once "helpers.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['btn_registrasi'])) {
    header("Location: registrasi.php");
    exit();
}

// Gunakan trim() agar konsisten dengan proses_login.php
$username = trim($_POST['username'] ?? '');
$namaLengkap = trim($_POST['nama_lengkap'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'mahasiswa';

if (empty($username) || empty($namaLengkap) || empty($password)) {
    header("Location: registrasi.php?status=empty");
    exit();
}

if (!in_array($role, ['admin', 'mahasiswa'], true)) {
    $role = 'mahasiswa';
}

try {
    // 1. Memeriksa duplikasi username (Prepared Statement)
    $sqlCheck = "SELECT id_pengguna FROM pengguna WHERE username = ?";
    $stmtCheck = $koneksi->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $username);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $stmtCheck->close();
        $koneksi->close();
        header("Location: registrasi.php?status=exists");
        exit();
    }
    $stmtCheck->close();

    // 2. Hashing kata sandi di PHP
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // 3. Menyimpan pengguna baru
    $sqlInsert = "INSERT INTO pengguna (username, nama_lengkap, password_hash, role) VALUES (?, ?, ?, ?)";
    $stmtInsert = $koneksi->prepare($sqlInsert);
    $stmtInsert->bind_param("ssss", $username, $namaLengkap, $passwordHash, $role);

    $stmtInsert->execute();
    $stmtInsert->close();
    $koneksi->close();

    header("Location: registrasi.php?status=success");
    exit();
} catch (mysqli_sql_exception $e) {
    if (isset($stmtCheck)) $stmtCheck->close();
    if (isset($stmtInsert)) $stmtInsert->close();
    $koneksi->close();

    header("Location: registrasi.php?status=failed");
    exit();
}