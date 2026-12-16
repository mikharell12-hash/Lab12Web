-- Skema database Praktikum 10 dan Praktikum 11: PHP OOP, Framework Modular, dan Autentikasi
-- Nama: Alleizandro Lim | NIM: 312510395 | Kelas: I252A

CREATE DATABASE IF NOT EXISTS latihan_oop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE latihan_oop;

DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS data_barang;
DROP TABLE IF EXISTS users;

-- Hash password dihasilkan melalui PHP password_hash(..., PASSWORD_DEFAULT)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (nama, email, password_hash, role) VALUES
('Alleizandro Lim', 'alleizandro@kampus.ac.id', '$2y$12$v9vlZ6MXB0OKH.v528LLiuJ6IZVHGS/ebsXRI38iORKwDaCrJvKp.', 'admin'),
('Nadia Putri', 'nadia.editor@kampus.ac.id', '$2y$12$eQeXRSkexV6/MwtipMOrlOHyIY/qHdVjczvKMnpTgmpv7yEsg7LU2', 'user'),
('Dimas Saputra', 'dimas.gudang@kampus.ac.id', '$2y$12$josxdmGT0sBnRj0PHrF04eVxacwBvOYmXDWu8kWMapaZETSdCCy8W', 'user');

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(80) NOT NULL UNIQUE,
    slug VARCHAR(90) NOT NULL UNIQUE,
    deskripsi VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO kategori (nama_kategori, slug, deskripsi) VALUES
('PHP OOP', 'php-oop', 'Konsep class, object, constructor, dan visibility pada PHP.'),
('Basis Data', 'basis-data', 'Pengelolaan koneksi MySQLi dan prepared statement yang aman.'),
('Arsitektur Web', 'arsitektur-web', 'Pola front controller, template bersama, dan routing whitelist.');

CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(180) NOT NULL,
    kategori_id INT NOT NULL,
    status ENUM('Terbit', 'Draf') NOT NULL DEFAULT 'Terbit',
    tag VARCHAR(180) DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori
        FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
(
    'Memisahkan Class Library dan Halaman Modul pada PHP',
    1,
    'Terbit',
    'oop, class, modular',
    'Menempatkan class Form dan Database di folder class/ menjaga kode tetap rapi. Setiap halaman modul cukup memuat file class dengan require_once lalu membuat object sesuai kebutuhan.'
),
(
    'Mengapa Prepared Statement Mencegah SQL Injection',
    2,
    'Terbit',
    'mysqli, keamanan, sql',
    'Prepared statement memisahkan struktur perintah SQL dari nilai input pengguna. Tanda kutip atau karakter khusus dari form diperlakukan sebagai data teks, bukan potongan perintah SQL.'
),
(
    'Pola Front Controller dan Whitelist Route di index.php',
    3,
    'Draf',
    'routing, htaccess, keamanan',
    'Seluruh permintaan diarahkan ke index.php melalui .htaccess. Router mencocokkan segmen modul dan halaman ke daftar whitelist sehingga rute asing langsung dikembalikan sebagai 404.'
);

CREATE TABLE data_barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    harga_beli DECIMAL(12, 0) NOT NULL DEFAULT 0,
    harga_jual DECIMAL(12, 0) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO data_barang (kategori, nama, deskripsi, harga_beli, harga_jual, stok) VALUES
('Elektronik', 'HP Samsung Android', 'Layar Super AMOLED 6.5 inci, baterai 5000mAh, dukungan NFC.', 2000000, 2400000, 8),
('Elektronik', 'HP Xiaomi Android', 'Prosesor octa-core hemat daya, kamera utama 50MP, pengisian 33W.', 1500000, 1850000, 12),
('Elektronik', 'HP OPPO Android', 'RAM 8GB, penyimpanan internal 256GB, sertifikasi cipratan IP54.', 1800000, 2300000, 6),
('Komputer', 'Laptop ASUS VivoBook 14', 'SSD NVMe 512GB, layar IPS Full HD anti-silau untuk pemrograman.', 6800000, 7650000, 4),
('Aksesoris', 'Keyboard Mekanik 75%', 'Switch tactile dengan kabel USB Type-C lepas-pasang.', 350000, 480000, 15);
