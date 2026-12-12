<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_ppdb';

try {
    // 1. Hubungkan ke server MySQL tanpa nama database
    $conn = new mysqli($db_host, $db_user, $db_pass);

    // 2. Buat database jika belum ada, lalu pilih & atur charset
    $conn->query("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($db_name);
    $conn->set_charset('utf8mb4');

    // 3. Buat tabel pendaftaran & admin jika belum ada
    $conn->query("
        CREATE TABLE IF NOT EXISTS `pendaftaran` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_lengkap` VARCHAR(100) NOT NULL,
            `nisn` VARCHAR(10) NOT NULL UNIQUE,
            `tempat_lahir` VARCHAR(50) NOT NULL,
            `tanggal_lahir` DATE NOT NULL,
            `jenis_kelamin` VARCHAR(20) NOT NULL,
            `alamat` TEXT NOT NULL,
            `asal_sekolah` VARCHAR(100) NOT NULL,
            `no_hp` VARCHAR(15) NOT NULL,
            `jurusan` VARCHAR(10) NOT NULL,
            `tanggal_daftar` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS `admin` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `nama_admin` VARCHAR(100) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // 4. Cek jumlah baris admin; jika 0, masukkan akun awal
    $res_admin = $conn->query('SELECT COUNT(*) AS total FROM `admin`');
    $row_admin = $res_admin->fetch_assoc();
    $res_admin->free();

    if ((int)($row_admin['total'] ?? 0) === 0) {
        $default_user = 'admin';
        $default_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $default_nama = 'Panitia PPDB SMK PGRI 2';

        $stmt_admin = $conn->prepare('INSERT INTO `admin` (`username`, `password`, `nama_admin`) VALUES (?, ?, ?)');
        $stmt_admin->bind_param('sss', $default_user, $default_pass, $default_nama);
        $stmt_admin->execute();
        $stmt_admin->close();
    }
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die('Koneksi atau inisialisasi database gagal. Pastikan layanan MySQL aktif.');
}

function e($str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function generate_csrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || $token === null || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
