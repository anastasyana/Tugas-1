-- ============================================
-- Personal Home Page Database
-- ============================================

CREATE DATABASE IF NOT EXISTS personal_web;
USE personal_web;

-- ============================================
-- Tabel Users
-- ============================================
DROP TABLE IF EXISTS studies;
DROP TABLE IF EXISTS level;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Tabel Level
-- ============================================
CREATE TABLE level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Tabel Studies
-- ============================================
CREATE TABLE studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    idlevel INT NOT NULL,
    keterangan TEXT,
    tahun_lulus VARCHAR(10),
    foto_sekolah VARCHAR(255),
    FOREIGN KEY (idlevel) REFERENCES level(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Seed Data
-- ============================================

-- Default admin user (password: admin123)
INSERT INTO users (username, password, nama, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Default level data
INSERT INTO level (nama) VALUES
('TK'),
('SD'),
('SMP'),
('SMA'),
('D3'),
('S1'),
('S2'),
('S3');

-- Sample studies data
INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES
('TK Pembina', 1, 'Taman Kanak-Kanak Pembina Negeri', '2008', NULL),
('SDN 01 Jakarta', 2, 'Sekolah Dasar Negeri 01 Jakarta Selatan', '2014', NULL),
('SMPN 1 Jakarta', 3, 'Sekolah Menengah Pertama Negeri 1 Jakarta', '2017', NULL),
('SMAN 1 Jakarta', 4, 'Sekolah Menengah Atas Negeri 1 Jakarta', '2020', NULL),
('Universitas Indonesia', 6, 'Program Studi Teknik Informatika', '2024', NULL);
