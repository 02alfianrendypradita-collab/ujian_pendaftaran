CREATE DATABASE IF NOT EXISTS db_ppdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ppdb;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'operator', 'siswa') NOT NULL DEFAULT 'siswa',
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jurusan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  deskripsi TEXT NULL,
  kuota INT UNSIGNED NOT NULL DEFAULT 72,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO jurusan (kode, nama) VALUES
('RPL', 'Rekayasa Perangkat Lunak'), ('TKJ', 'Teknik Komputer dan Jaringan'),
('TSM', 'Teknik Sepeda Motor'), ('DKV', 'Desain Komunikasi Visual'),
('TBKR', 'Teknik Body Kendaraan Ringan'), ('TAB', 'Teknik Alat Berat'),
('TKR', 'Teknik Kendaraan Ringan'), ('TPM', 'Teknik Pemesinan'), ('TPL', 'Teknik Pengelasan');

CREATE TABLE IF NOT EXISTS pendaftaran (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lengkap VARCHAR(100) NOT NULL,
  nisn VARCHAR(10) NOT NULL,
  tempat_lahir VARCHAR(50) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  jenis_kelamin VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  asal_sekolah VARCHAR(100) NOT NULL,
  no_hp VARCHAR(15) NOT NULL,
  jurusan VARCHAR(10) NOT NULL,
  status ENUM('menunggu', 'diverifikasi', 'diterima', 'ditolak') NOT NULL DEFAULT 'menunggu',
  catatan_admin TEXT NULL,
  verified_by INT UNSIGNED NULL,
  verified_at DATETIME NULL,
  tanggal_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pendaftaran_nisn (nisn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
