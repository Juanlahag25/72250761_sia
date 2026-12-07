<?php
require_once "koneksi.php";
require_once "helpers.php";

// Proteksi Halaman: Boleh diakses Admin maupun Mahasiswa
check_role(['admin', 'mahasiswa']);

// Pastikan kolom 'foto' sudah ada di tabel mahasiswa database Anda
$sql = "SELECT foto, nim, nama, prodi, hobi, created_at FROM mahasiswa";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - Portal Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SIUKDW</a>
            <div class="d-flex align-items-center text-white gap-3">
                <span>
                    Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
                    <span class="badge bg-light text-primary ms-1"><?= strtoupper($_SESSION['role']) ?></span>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container py-5">

        <!-- Card Daftar Mahasiswa -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center rounded-top-4">
                <h4 class="mb-0 fw-bold text-primary">Daftar Mahasiswa Aktif</h4>

                <!-- HANYA ADMIN YANG DAPAT MELIHAT TOMBOL TAMBAH DATA -->
                <a href="cetak_laporan.php" target="_blank" class="btn btnoutline-danger fw-bold mb-3">Cetak Laporan PDF</a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="daftar.php" class="btn btn-primary btn-sm fw-semibold">+ Tambah Mahasiswa Baru</a>
                <?php endif; ?>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Foto</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>Hobi</th>
                                <th>Dibuat</th>
                                <th class="text-center">KTM</th>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <th class="text-center">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <!-- Kolom Foto -->
                                        <td class="text-center">
                                            <?php if (!empty($row["foto"]) && file_exists("uploads/" . $row["foto"])): ?>
                                                <img src="uploads/<?= htmlspecialchars($row["foto"]) ?>"
                                                    alt="Foto <?= htmlspecialchars($row["nama"]) ?>"
                                                    class="rounded-circle object-fit-cover border" width="50" height="50">
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <td><?= htmlspecialchars($row["nim"]) ?></td>
                                        <td><?= htmlspecialchars($row["nama"]) ?></td>
                                        <td><?= htmlspecialchars($row["prodi"]) ?></td>
                                        <td><?= htmlspecialchars($row["hobi"] ?? "-") ?></td>
                                        <td><?= htmlspecialchars($row["created_at"]) ?></td>

                                        <!-- HANYA ADMIN YANG DAPAT MELIHAT EDIT & HAPUS -->
                                        <?php if ($_SESSION['role'] === 'admin'): ?>
                                            <td class="text-center">
                                                <a href="cetak_ktm.php?nim=<?= urlencode($row['nim']) ?>" target="_blank" class="btn btn-info text-dark fw-semibold btn-sm">PDF KTM</a>
                                            </td>
                                            <td class="text-center">
                                                <a href="edit.php?nim=<?= urlencode($row['nim']) ?>"
                                                    class="btn btn-warning btn-sm">Edit</a>
                                                <a href="delete.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    Hapus
                                                </a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= $_SESSION['role'] === 'admin' ? '7' : '6' ?>"
                                        class="text-center text-muted py-4">
                                        Belum ada data mahasiswa yang tersimpan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>