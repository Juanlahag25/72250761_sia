<?php
// helpers.php
declare(strict_types=1);

/** Memulai sesi secara aman jika belum berjalan */
function init_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0, // Hancur saat browser ditutup
            'path' => '/',
            'httponly' => true, // Mencegah akses cookie via JavaScript (Mitigasi XSS)
            'samesite' => 'Lax' // Proteksi dari serangan CSRF
        ]);
        session_start();
    }
}

/**
 * Mencegah serangan Session Fixation dengan meregenerasi ID Sesi saat login
 */
function regenerate_user_session(array $userData): void
{
    init_session();
    session_regenerate_id(true);

    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_id'] = $userData['id_pengguna'];
    $_SESSION['username'] = $userData['username'];
    $_SESSION['nama'] = $userData['nama_lengkap'];
    $_SESSION['role'] = $userData['role'];
    $_SESSION['last_login'] = time();
}

/** Membersihkan input teks dari karakter berbahaya (Pencegahan XSS & Whitespace) */
function sanitize_input(string $data): string
{
    $data = trim($data);
    $data = stripslashes($data);
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Memastikan pengguna sudah login
 */
function check_auth(): void
{
    init_session();
    if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
        header("Location: login.php?status=unauthorized");
        exit();
    }
}

/** Memastikan pengguna memiliki peran tertentu yang diizinkan (Middleware RBAC) */
function check_role(array $allowedRoles): void
{
    check_auth();
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        echo "<h1 style='color:red; text-align:center; margin-top:50px;'>403 Akses Ditolak!</h1>";
        echo "<p style='text-align:center;'>Anda tidak memiliki izin untuk mengakses halaman ini.</p>";
        echo "<p style='text-align:center;'><a href='index.php'>Kembali ke Beranda</a></p>";
        exit();
    }
}

/** Validasi format NIM (harus 8 digit angka) */
function validate_nim(string $nim): bool
{
    return preg_match('/^[0-9]{8}$/', $nim) === 1;
}

/** Validasi dan proses unggah foto profil mahasiswa */
function upload_foto_mahasiswa(array $fileInput, string $nim, string $targetDir = 'uploads/'): array
{
    // 1. Jika tidak ada file yang diunggah (opsional)
    if (!isset($fileInput['error']) || $fileInput['error'] === UPLOAD_ERR_NO_FILE) {
        return ['status' => true, 'filename' => null, 'error' => ''];
    }

    // 2. Periksa error bawaan proses upload HTTP
    if ($fileInput['error'] !== UPLOAD_ERR_OK) {
        return [
            'status' => false,
            'filename' => null,
            'error' => 'Terjadi kesalahan saat mengunggah berkas.'
        ];
    }

    // 3. Validasi ukuran maksimal (2 MB)
    $maxSize = 2 * 1024 * 1024;
    if ($fileInput['size'] > $maxSize) {
        return [
            'status' => false,
            'filename' => null,
            'error' => 'Ukuran foto maksimal 2 MB!'
        ];
    }

    // 4. Validasi tipe MIME asli menggunakan Fileinfo (bukan dari $_FILES['type'])
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fileInput['tmp_name']);
    finfo_close($finfo);

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mimeType, $allowedMimes)) {
        return [
            'status' => false,
            'filename' => null,
            'error' => 'Format berkas tidak valid! Hanya diperbolehkan JPG, PNG, atau WEBP.'
        ];
    }

    // 5. Pastikan folder tujuan tersedia
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // 6. Generate nama file acak yang aman
    $ext = $allowedMimes[$mimeType];
    $newFileName = 'mhs_' . $nim . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $destination = $targetDir . $newFileName;

    // 7. Pindahkan berkas dari direktori sementara ke folder uploads/
    if (move_uploaded_file($fileInput['tmp_name'], $destination)) {
        return ['status' => true, 'filename' => $newFileName, 'error' => ''];
    }

    // 8. Fallback jika gagal memindahkan file
    return [
        'status' => false,
        'filename' => null,
        'error' => 'Gagal menyimpan berkas foto ke server.'
    ];
}

/** Menggabungkan array checkbox hobi menjadi string aman dipisah koma */
function process_hobi(array $hobiArr): string
{
    $cleanHobi = [];
    foreach ($hobiArr as $item) {
        if (is_string($item) && trim($item) !== '') {
            $cleanHobi[] = sanitize_input($item);
        }
    }
    return implode(', ', $cleanHobi);
}

/** Menghapus berkas foto dari folder uploads jika ada */
function hapus_foto_lama(?string $filename, string $targetDir = 'uploads/'): void
{
    if (!empty($filename)) {
        $filePath = $targetDir . basename($filename);
        if (file_exists($filePath) && is_file($filePath)) {
            unlink($filePath);
        }
    }
}

/**
* Memformat timestamp database menjadi format tanggal Indonesia
*/
function format_tanggal_indo(?string $datetime): string {
 if (empty($datetime)) return '-';
 return date('d-m-Y H:i', strtotime($datetime));
}