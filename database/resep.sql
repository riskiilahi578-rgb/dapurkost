-- =====================================================
-- Database: resep
-- Sistem Manajemen Resep Masakan
-- =====================================================

CREATE DATABASE IF NOT EXISTS resep CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resep;

-- =====================================================
-- Tabel resep
-- =====================================================
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kategori ENUM('makanan', 'minuman') NOT NULL,
    bahan TEXT NOT NULL,
    langkah TEXT NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    populer TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Contoh data awal
INSERT INTO recipes (nama, kategori, bahan, langkah, populer) VALUES
('Nasi Goreng Spesial', 'makanan', '2 piring nasi putih\n2 butir telur\n3 siung bawang putih\n2 sdm kecap manis\nGaram dan merica secukupnya', 'Tumis bawang putih hingga harum.\nMasukkan telur, orak-arik.\nTambahkan nasi, aduk rata.\nBeri kecap manis, garam, dan merica.\nMasak hingga matang dan sajikan.', 1),
('Es Teh Manis', 'minuman', '1 kantong teh celup\n200 ml air panas\n2 sdm gula pasir\nEs batu secukupnya', 'Seduh teh dengan air panas selama 5 menit.\nTambahkan gula, aduk hingga larut.\nTuang ke gelas berisi es batu.\nSajikan dingin.', 0);

-- =====================================================
-- Tabel users (admin & user biasa)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    kode_unik VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun admin default
-- username : admin
-- password : admin123
-- kode unik: ADM-7X9K2
INSERT INTO users (nama, username, password, role, kode_unik) VALUES
('Administrator', 'admin', '$2b$10$H7vB.iYmhP8julZH4hxDr.5.KaGw7pqG3KTmN3.TOFe69/EKKYUTK', 'admin', 'ADM-7X9K2');
