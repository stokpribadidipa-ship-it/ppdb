-- Database: db_ppdb
CREATE DATABASE IF NOT EXISTS `db_ppdb`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_ppdb`;

-- Tabel pendaftaran (11 kolom)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel admin
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_admin` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun admin awal: username 'admin', password 'admin123' (bcrypt password_hash)
INSERT INTO `admin` (`username`, `password`, `nama_admin`)
VALUES (
  'admin',
  '$2y$10$s2CvJRdK18tOIcRAFddI0uCifxjH2jmd/iTDdTyJzPE2VeSKmnCvy',
  'Panitia PPDB SMK PGRI 2'
)
ON DUPLICATE KEY UPDATE `username` = `username`;
