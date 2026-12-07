<?php
declare(strict_types=1);

$host = "localhost";
$username = "root";
$password = "";
$database = "db_siukdw";
$port = 3307;

$koneksi = new mysqli($host, $username, $password, $database, $port);

if ($koneksi->connect_error) {
    die("Gagal Terhubung: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");