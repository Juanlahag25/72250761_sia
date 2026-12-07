
<?php
require_once "helpers.php";

// Proteksi Ketat: Khusus Role Admin
check_role(['admin']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Executive Dashboard</title>
</head>
<body>

    <h2>Panel Kontrol Administrator</h2>

    <p>
        Selamat datang kembali, Master Administrator:
        <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
    </p>

    <hr>

    <p>
        <a href="index.php">Kelola Data Mahasiswa</a> |
        <a href="logout.php">Keluar Sistem (Logout)</a>
    </p>

</body>
</html>