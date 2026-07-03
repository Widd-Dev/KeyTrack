-- ====================================
-- KEYTRACK UNUGHA - DATABASE SCHEMA
-- Universitas Nahdlatul Ulama Al Ghazali Cilacap
-- Reset & Rebuild: 2026-07-02
-- ====================================

-- Create Database
CREATE DATABASE IF NOT EXISTS keytrack_unugha;
USE keytrack_unugha;

-- ====================================
-- DROP TABLES (urutan karena FK)
-- ====================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS riwayat;
DROP TABLE IF EXISTS pengembalian;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS kunci;
DROP TABLE IF EXISTS ruangan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ====================================
-- TABLE: USERS
-- Tipe: Admin, Mahasiswa, Dosen, Staf Karyawan
-- ====================================
CREATE TABLE users (
    user_id     INT PRIMARY KEY AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('Admin','Mahasiswa','Dosen','Staf Karyawan') NOT NULL DEFAULT 'Mahasiswa',
    phone       VARCHAR(20),
    nim_nip     VARCHAR(50),
    jurusan     VARCHAR(100),
    semester    INT DEFAULT 0,
    avatar      VARCHAR(255),
    status      ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    last_login  DATETIME,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (username),
    INDEX (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: RUANGAN (Rooms)
-- ====================================
CREATE TABLE ruangan (
    ruangan_id   INT PRIMARY KEY AUTO_INCREMENT,
    kode_ruangan VARCHAR(20)  NOT NULL UNIQUE,
    nama_ruangan VARCHAR(100) NOT NULL,
    gedung       VARCHAR(50)  NOT NULL,
    lantai       INT          NOT NULL,
    deskripsi    TEXT,
    status       ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (kode_ruangan),
    INDEX (gedung),
    INDEX (lantai),
    INDEX (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: KUNCI (Keys)
-- ====================================
CREATE TABLE kunci (
    kunci_id    INT PRIMARY KEY AUTO_INCREMENT,
    kode_kunci  VARCHAR(20)  NOT NULL UNIQUE,
    nama_kunci  VARCHAR(100) NOT NULL,
    ruangan_id  INT          NOT NULL,
    qr_code     VARCHAR(255),
    status      ENUM('Tersedia','Dipinjam','Rusak') NOT NULL DEFAULT 'Tersedia',
    kondisi     VARCHAR(50),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ruangan_id) REFERENCES ruangan(ruangan_id) ON DELETE RESTRICT,
    INDEX (kode_kunci),
    INDEX (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: PEMINJAMAN (Borrowing)
-- ====================================
CREATE TABLE peminjaman (
    peminjaman_id      INT PRIMARY KEY AUTO_INCREMENT,
    kunci_id           INT          NOT NULL,
    ruangan_id         INT          NOT NULL,
    user_id            INT,
    nama_peminjam      VARCHAR(100) NOT NULL,
    nim_nip            VARCHAR(50)  NOT NULL,
    tanggal_pinjam     DATETIME     NOT NULL,
    batas_pengembalian DATETIME     NOT NULL,
    keperluan          TEXT,
    status             ENUM('Aktif','Dikembalikan','Terlambat','Hilang') NOT NULL DEFAULT 'Aktif',
    catatan            TEXT,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kunci_id)   REFERENCES kunci(kunci_id)     ON DELETE RESTRICT,
    FOREIGN KEY (ruangan_id) REFERENCES ruangan(ruangan_id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id)    REFERENCES users(user_id)      ON DELETE SET NULL,
    INDEX (status),
    INDEX (tanggal_pinjam)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: PENGEMBALIAN (Returns)
-- ====================================
CREATE TABLE pengembalian (
    pengembalian_id    INT PRIMARY KEY AUTO_INCREMENT,
    peminjaman_id      INT          NOT NULL,
    kunci_id           INT          NOT NULL,
    tanggal_pengembalian DATETIME   NOT NULL,
    kondisi            VARCHAR(50),
    denda              DECIMAL(12,2) DEFAULT 0,
    catatan            TEXT,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (peminjaman_id) REFERENCES peminjaman(peminjaman_id) ON DELETE RESTRICT,
    FOREIGN KEY (kunci_id)      REFERENCES kunci(kunci_id)            ON DELETE RESTRICT,
    INDEX (tanggal_pengembalian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: RIWAYAT (Activity Log)
-- ====================================
CREATE TABLE riwayat (
    riwayat_id     INT PRIMARY KEY AUTO_INCREMENT,
    user_id        INT,
    tipe_aktivitas VARCHAR(50) NOT NULL,
    deskripsi      TEXT        NOT NULL,
    tabel_terkait  VARCHAR(50),
    id_terkait     INT,
    ip_address     VARCHAR(45),
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX (created_at),
    INDEX (tipe_aktivitas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- SEED DATA: USERS
-- Hanya Admin satu akun, sistem bersih dari pengguna lain
-- Password admin: admin123
-- ============================================================
INSERT INTO users (nama, username, email, password, role, phone, status) VALUES
('Administrator', 'admin', 'admin@unugha.ac.id', '0192023a7bbd73250516f069df18b500', 'Admin', '081234567890', 'Aktif');
-- Catatan: password di atas adalah MD5 dari "admin123" yang akan otomatis diupgrade ke bcrypt saat login pertama.


-- ============================================================
-- SEED DATA: RUANGAN
-- Gedung Hijau (3 lantai) | Gedung Putih (3 lantai) | Gedung FKI (1 lantai)
-- ============================================================

-- ---- GEDUNG HIJAU - LANTAI 1 ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('GH-A1', 'Ruang A1', 'Gedung Hijau', 1, 'Aktif'),
('GH-A2', 'Ruang A2', 'Gedung Hijau', 1, 'Aktif'),
('GH-A3', 'Ruang A3', 'Gedung Hijau', 1, 'Aktif'),
('GH-A4', 'Ruang A4', 'Gedung Hijau', 1, 'Aktif'),
('GH-A5', 'Ruang A5', 'Gedung Hijau', 1, 'Aktif'),
('GH-A6', 'Ruang A6', 'Gedung Hijau', 1, 'Aktif');

-- ---- GEDUNG HIJAU - LANTAI 2 ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('GH-B1', 'Ruang B1', 'Gedung Hijau', 2, 'Aktif'),
('GH-B2', 'Ruang B2', 'Gedung Hijau', 2, 'Aktif'),
('GH-B3', 'Ruang B3', 'Gedung Hijau', 2, 'Aktif'),
('GH-B4', 'Ruang B4', 'Gedung Hijau', 2, 'Aktif'),
('GH-B5', 'Ruang B5', 'Gedung Hijau', 2, 'Aktif'),
('GH-LJ', 'Lab Jaringan', 'Gedung Hijau', 2, 'Aktif');

-- ---- GEDUNG HIJAU - LANTAI 3 ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('GH-C1', 'Ruang C1', 'Gedung Hijau', 3, 'Aktif'),
('GH-C2', 'Ruang C2', 'Gedung Hijau', 3, 'Aktif'),
('GH-C3', 'Ruang C3', 'Gedung Hijau', 3, 'Aktif'),
('GH-C4', 'Ruang C4', 'Gedung Hijau', 3, 'Aktif'),
('GH-AU1', 'Auditorium 1', 'Gedung Hijau', 3, 'Aktif');

-- ---- GEDUNG PUTIH - LANTAI 1 ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('GP-LB',  'Lab Bahasa',       'Gedung Putih', 1, 'Aktif'),
('GP-AK',  'Ruang Akademik',   'Gedung Putih', 1, 'Aktif'),
('GP-LTI', 'Lab Teknik Industri', 'Gedung Putih', 1, 'Aktif'),
('GP-RR',  'Ruang Rapat',      'Gedung Putih', 1, 'Aktif');

-- ---- GEDUNG PUTIH - LANTAI 2 ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('GP-D1',   'Ruang D1',    'Gedung Putih', 2, 'Aktif'),
('GP-D2',   'Ruang D2',    'Gedung Putih', 2, 'Aktif'),
('GP-D3',   'Ruang D3',    'Gedung Putih', 2, 'Aktif'),
('GP-D4',   'Ruang D4',    'Gedung Putih', 2, 'Aktif'),
('GP-LIOT', 'Lab IOT',     'Gedung Putih', 2, 'Aktif'),
('GP-LK',   'Lab Komputer','Gedung Putih', 2, 'Aktif');

-- ---- GEDUNG PUTIH - LANTAI 3 ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('GP-E1',  'Ruang E1',     'Gedung Putih', 3, 'Aktif'),
('GP-E2',  'Ruang E2',     'Gedung Putih', 3, 'Aktif'),
('GP-E3',  'Ruang E3',     'Gedung Putih', 3, 'Aktif'),
('GP-E4',  'Ruang E4',     'Gedung Putih', 3, 'Aktif'),
('GP-AU2', 'Auditorium 2', 'Gedung Putih', 3, 'Aktif');

-- ---- GEDUNG FKI - LANTAI 1 (satu-satunya lantai) ----
INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES
('FKI-F1',   'Ruang F1',  'Gedung FKI', 1, 'Aktif'),
('FKI-F2',   'Ruang F2',  'Gedung FKI', 1, 'Aktif'),
('FKI-F3',   'Ruang F3',  'Gedung FKI', 1, 'Aktif'),
('FKI-F4',   'Ruang F4',  'Gedung FKI', 1, 'Aktif'),
('FKI-F5',   'Ruang F5',  'Gedung FKI', 1, 'Aktif'),
('FKI-AULA', 'Aula FKI',  'Gedung FKI', 1, 'Aktif');


-- ============================================================
-- SEED DATA: KUNCI
-- Setiap ruangan punya 1 kunci, semua status Tersedia
-- ruangan_id mengikuti urutan INSERT di atas (1-39)
-- ============================================================

-- ---- GEDUNG HIJAU - LANTAI 1 ---- (ruangan_id 1-6)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-HIJAU-A1',  'Kunci Gedung Hijau - Ruang A1', 1, 'Tersedia'),
('KNC-GEDUNG-HIJAU-A2',  'Kunci Gedung Hijau - Ruang A2', 2, 'Tersedia'),
('KNC-GEDUNG-HIJAU-A3',  'Kunci Gedung Hijau - Ruang A3', 3, 'Tersedia'),
('KNC-GEDUNG-HIJAU-A4',  'Kunci Gedung Hijau - Ruang A4', 4, 'Tersedia'),
('KNC-GEDUNG-HIJAU-A5',  'Kunci Gedung Hijau - Ruang A5', 5, 'Tersedia'),
('KNC-GEDUNG-HIJAU-A6',  'Kunci Gedung Hijau - Ruang A6', 6, 'Tersedia');

-- ---- GEDUNG HIJAU - LANTAI 2 ---- (ruangan_id 7-12)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-HIJAU-B1',  'Kunci Gedung Hijau - Ruang B1',    7,  'Tersedia'),
('KNC-GEDUNG-HIJAU-B2',  'Kunci Gedung Hijau - Ruang B2',    8,  'Tersedia'),
('KNC-GEDUNG-HIJAU-B3',  'Kunci Gedung Hijau - Ruang B3',    9,  'Tersedia'),
('KNC-GEDUNG-HIJAU-B4',  'Kunci Gedung Hijau - Ruang B4',    10, 'Tersedia'),
('KNC-GEDUNG-HIJAU-B5',  'Kunci Gedung Hijau - Ruang B5',    11, 'Tersedia'),
('KNC-GEDUNG-HIJAU-LJ',  'Kunci Gedung Hijau - Lab Jaringan',12, 'Tersedia');

-- ---- GEDUNG HIJAU - LANTAI 3 ---- (ruangan_id 13-17)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-HIJAU-C1',  'Kunci Gedung Hijau - Ruang C1',    13, 'Tersedia'),
('KNC-GEDUNG-HIJAU-C2',  'Kunci Gedung Hijau - Ruang C2',    14, 'Tersedia'),
('KNC-GEDUNG-HIJAU-C3',  'Kunci Gedung Hijau - Ruang C3',    15, 'Tersedia'),
('KNC-GEDUNG-HIJAU-C4',  'Kunci Gedung Hijau - Ruang C4',    16, 'Tersedia'),
('KNC-GEDUNG-HIJAU-AU1', 'Kunci Gedung Hijau - Auditorium 1',17, 'Tersedia');

-- ---- GEDUNG PUTIH - LANTAI 1 ---- (ruangan_id 18-21)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-PUTIH-LB',  'Kunci Gedung Putih - Lab Bahasa',          18, 'Tersedia'),
('KNC-GEDUNG-PUTIH-AK',  'Kunci Gedung Putih - Ruang Akademik',      19, 'Tersedia'),
('KNC-GEDUNG-PUTIH-LTI', 'Kunci Gedung Putih - Lab Teknik Industri', 20, 'Tersedia'),
('KNC-GEDUNG-PUTIH-RR',  'Kunci Gedung Putih - Ruang Rapat',         21, 'Tersedia');

-- ---- GEDUNG PUTIH - LANTAI 2 ---- (ruangan_id 22-27)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-PUTIH-D1',   'Kunci Gedung Putih - Ruang D1',   22, 'Tersedia'),
('KNC-GEDUNG-PUTIH-D2',   'Kunci Gedung Putih - Ruang D2',   23, 'Tersedia'),
('KNC-GEDUNG-PUTIH-D3',   'Kunci Gedung Putih - Ruang D3',   24, 'Tersedia'),
('KNC-GEDUNG-PUTIH-D4',   'Kunci Gedung Putih - Ruang D4',   25, 'Tersedia'),
('KNC-GEDUNG-PUTIH-LIOT', 'Kunci Gedung Putih - Lab IOT',    26, 'Tersedia'),
('KNC-GEDUNG-PUTIH-LK',   'Kunci Gedung Putih - Lab Komputer', 27, 'Tersedia');

-- ---- GEDUNG PUTIH - LANTAI 3 ---- (ruangan_id 28-32)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-PUTIH-E1',  'Kunci Gedung Putih - Ruang E1',    28, 'Tersedia'),
('KNC-GEDUNG-PUTIH-E2',  'Kunci Gedung Putih - Ruang E2',    29, 'Tersedia'),
('KNC-GEDUNG-PUTIH-E3',  'Kunci Gedung Putih - Ruang E3',    30, 'Tersedia'),
('KNC-GEDUNG-PUTIH-E4',  'Kunci Gedung Putih - Ruang E4',    31, 'Tersedia'),
('KNC-GEDUNG-PUTIH-AU2', 'Kunci Gedung Putih - Auditorium 2',32, 'Tersedia');

-- ---- GEDUNG FKI - LANTAI 1 ---- (ruangan_id 33-38)
INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, status) VALUES
('KNC-GEDUNG-FKI-F1',   'Kunci Gedung FKI - Ruang F1', 33, 'Tersedia'),
('KNC-GEDUNG-FKI-F2',   'Kunci Gedung FKI - Ruang F2', 34, 'Tersedia'),
('KNC-GEDUNG-FKI-F3',   'Kunci Gedung FKI - Ruang F3', 35, 'Tersedia'),
('KNC-GEDUNG-FKI-F4',   'Kunci Gedung FKI - Ruang F4', 36, 'Tersedia'),
('KNC-GEDUNG-FKI-F5',   'Kunci Gedung FKI - Ruang F5', 37, 'Tersedia'),
('KNC-GEDUNG-FKI-AULA', 'Kunci Gedung FKI - Aula FKI', 38, 'Tersedia');

-- ============================================================
-- INFO: Sistem bersih, belum ada peminjaman/pengembalian
-- Login Admin: username=admin | password=admin123
-- ============================================================
