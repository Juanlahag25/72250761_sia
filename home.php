<?php
declare(strict_types=1);
require_once "helpers.php";

check_role(['mahasiswa']);

echo "Selamat datang Mahasiswa, " . htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8');
echo "<br><br>";
echo "<a href='index.php'>Lihat Data Mahasiswa</a> | ";
echo "<a href='logout.php'>Logout</a>";