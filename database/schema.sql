-- Skema Database Sistem Admin Mahasiswa STTI NIIT I-Tech
CREATE DATABASE IF NOT EXISTS `db_mahasiswa_itech`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_mahasiswa_itech`;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('superadmin', 'admin') NOT NULL DEFAULT 'admin',
  `last_login` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nim` VARCHAR(20) NOT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `program_studi` ENUM('Teknik Informatika', 'Sistem Informasi') NOT NULL,
  `peminatan` VARCHAR(60) NOT NULL,
  `jenis_kelas` ENUM('Reguler/Hybrid', 'Karyawan') NOT NULL,
  `angkatan` SMALLINT UNSIGNED NOT NULL,
  `status` ENUM('Aktif', 'Cuti', 'Lulus', 'Non-Aktif') NOT NULL DEFAULT 'Aktif',
  `alamat` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mahasiswa_nim` (`nim`),
  UNIQUE KEY `uq_mahasiswa_email` (`email`),
  KEY `idx_mahasiswa_prodi` (`program_studi`),
  KEY `idx_mahasiswa_status` (`status`),
  KEY `idx_mahasiswa_angkatan` (`angkatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
