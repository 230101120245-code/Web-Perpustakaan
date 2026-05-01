-- =========================================
-- DATABASE PERPUSTAKAAN SUPER PREMIUM V5
-- Nama Database : perpustakaan
-- Import ke phpMyAdmin
-- =========================================

CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- =========================================
-- TABLE USERS
-- =========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    nama_lengkap VARCHAR(150),
    role ENUM('admin','anggota') DEFAULT 'anggota',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ADMIN DEFAULT
INSERT INTO users (username,password,nama_lengkap,role)
VALUES ('rina','rina28','Rina','admin');

-- =========================================
-- TABLE BUKU
-- =========================================
CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(200) NOT NULL,
    penulis VARCHAR(150),
    penerbit VARCHAR(150),
    tahun_terbit VARCHAR(10),
    kategori VARCHAR(100),
    stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku (judul_buku,penulis,penerbit,tahun_terbit,kategori,stok) VALUES
('Algoritma Pemrograman','Andi Setiawan','Informatika','2024','Teknologi',10),
('Basis Data MySQL','Rudi Hartono','Elex Media','2023','Teknologi',8),
('Laravel Untuk Pemula','Budi Santoso','Gramedia','2024','Programming',12),
('Matematika Diskrit','Dewi Lestari','Erlangga','2022','Pendidikan',7),
('Manajemen Perpustakaan','Siti Aminah','Andi Publisher','2021','Manajemen',5);

-- =========================================
-- TABLE ANGGOTA
-- =========================================
CREATE TABLE IF NOT EXISTS anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    username VARCHAR(100),
    alamat TEXT,
    no_hp VARCHAR(20),
    status ENUM('Aktif','Nonaktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABLE PEMINJAMAN
-- =========================================
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    judul_buku VARCHAR(200),
    tanggal_pinjam DATE,
    tanggal_kembali DATE,
    status ENUM('Dipinjam','Kembali') DEFAULT 'Dipinjam',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABLE PENGEMBALIAN
-- =========================================
CREATE TABLE IF NOT EXISTS pengembalian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    judul_buku VARCHAR(200),
    tanggal_kembali DATE,
    denda INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABLE RATING
-- =========================================
CREATE TABLE IF NOT EXISTS rating (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    judul_buku VARCHAR(200),
    rating INT,
    komentar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);