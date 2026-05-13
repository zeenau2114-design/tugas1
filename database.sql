-- =============================================
-- DATABASE: db_portofolio
-- Tugas 1 Personal Home Page
-- =============================================

CREATE DATABASE IF NOT EXISTS db_portofolio
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_portofolio;

-- Tabel member (untuk login)
CREATE TABLE IF NOT EXISTS member (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama     VARCHAR(100) NOT NULL,
  role     ENUM('admin','user') DEFAULT 'admin'
);

-- Tabel level (jenjang pendidikan)
CREATE TABLE IF NOT EXISTS level (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL
);

-- Tabel studies (riwayat pendidikan)
CREATE TABLE IF NOT EXISTS studies (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nama         VARCHAR(150) NOT NULL,
  idlevel      INT NOT NULL,
  keterangan   TEXT,
  tahun_lulus  YEAR,
  foto_sekolah VARCHAR(255),
  FOREIGN KEY (idlevel) REFERENCES level(id) ON DELETE CASCADE
);

-- =============================================
-- DATA AWAL
-- =============================================

-- User admin: password = SHA1(MD5('admin123'))
-- Sama persis dengan pola referensi
INSERT INTO member (username, password, nama, role) VALUES
('admin', SHA1(MD5('admin123')), 'Administrator', 'admin');

-- Jenjang pendidikan
INSERT INTO level (nama) VALUES
('TK'), ('SD'), ('SMP'), ('SMA'), ('S1');

-- Contoh data studies
INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus) VALUES
('TK Al-Hikmah', 1, 'Taman kanak-kanak pertama saya', 2008),
('SD Negeri 01 Depok', 2, 'Sekolah dasar tempat belajar membaca dan berhitung', 2014),
('SMP Negeri 5 Depok', 3, 'Aktif di kegiatan pramuka dan OSIS', 2017),
('SMA Negeri 2 Depok', 4, 'Jurusan IPA, aktif di ekskul pemrograman', 2020),
('Universitas Gunadarma', 6, 'Prodi Sistem Informasi, masih aktif', NULL);
