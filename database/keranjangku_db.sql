-- MySQL Database Script for AplikasiKeranjangku
-- Created: 2025
-- All tables dengan struktur lengkap dan relasi

-- Create Database
CREATE DATABASE IF NOT EXISTS keranjangku_db;
USE keranjangku_db;

-- Table: users
-- Menyimpan data pengguna (pelanggan, kasir, admin)
CREATE TABLE IF NOT EXISTS users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('pelanggan', 'kasir', 'admin') DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Table: kategori
-- Kategori produk
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) UNIQUE NOT NULL,
    INDEX idx_nama (nama_kategori)
);

-- Table: produk
-- Data produk dengan harga dan stok
CREATE TABLE IF NOT EXISTS produk (
    id_produk INT PRIMARY KEY AUTO_INCREMENT,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE,
    INDEX idx_kategori (id_kategori),
    INDEX idx_nama (nama_produk),
    INDEX idx_harga (harga),
    FULLTEXT INDEX ft_search (nama_produk, deskripsi)
);

-- Table: keranjang
-- Header keranjang belanja per user
CREATE TABLE IF NOT EXISTS keranjang (
    id_keranjang INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL UNIQUE,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    INDEX idx_user (id_user)
);

-- Table: keranjang_item
-- Item-item dalam keranjang
CREATE TABLE IF NOT EXISTS keranjang_item (
    id_item INT PRIMARY KEY AUTO_INCREMENT,
    id_keranjang INT NOT NULL,
    id_produk INT NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    FOREIGN KEY (id_keranjang) REFERENCES keranjang(id_keranjang) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE,
    INDEX idx_keranjang (id_keranjang),
    INDEX idx_produk (id_produk),
    UNIQUE KEY unique_item (id_keranjang, id_produk)
);

-- Table: pesanan
-- Pesanan dari pelanggan dengan tracking status
CREATE TABLE IF NOT EXISTS pesanan (
    id_pesanan INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    id_kasir INT,
    tanggal_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total INT NOT NULL,
    status ENUM('Menunggu', 'Diproses', 'Selesai', 'Batal') DEFAULT 'Menunggu',
    metode_pembayaran VARCHAR(50) DEFAULT 'Cash',
    alamat_pengiriman TEXT,
    catatan TEXT,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_kasir) REFERENCES users(id_user) ON DELETE SET NULL,
    INDEX idx_user (id_user),
    INDEX idx_kasir (id_kasir),
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_pesan)
);

-- Table: pembayaran (Optional - untuk tracking pembayaran terpisah)
CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT PRIMARY KEY AUTO_INCREMENT,
    id_pesanan INT NOT NULL UNIQUE,
    jumlah_bayar INT NOT NULL,
    metode VARCHAR(50),
    status_pembayaran ENUM('Pending', 'Berhasil', 'Gagal') DEFAULT 'Pending',
    tanggal_pembayaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    bukti_transfer VARCHAR(255),
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    INDEX idx_pesanan (id_pesanan),
    INDEX idx_status (status_pembayaran)
);

-- Insert Kategori Sample
INSERT INTO kategori (nama_kategori) VALUES 
('Elektronik'),
('Fashion'),
('Makanan & Minuman'),
('Buku'),
('Peralatan Rumah Tangga');

-- Insert Product Sample
INSERT INTO produk (id_kategori, nama_produk, deskripsi, harga, stok, gambar) VALUES
(1, 'Smartphone Android', 'Smartphone dengan prosesor terbaru', 3500000, 10, 'smartphone.jpg'),
(1, 'Headphone Wireless', 'Headphone nirkabel dengan kualitas audio bagus', 500000, 25, 'headphone.jpg'),
(2, 'Kaos Polos', 'Kaos polos berkualitas premium', 75000, 50, 'kaos.jpg'),
(2, 'Celana Jeans', 'Celana jeans dengan desain modern', 150000, 30, 'celana.jpg'),
(3, 'Kopi Premium', 'Kopi pilihan dari berbagai daerah', 50000, 100, 'kopi.jpg'),
(3, 'Teh Organik', 'Teh organik alami tanpa pestisida', 40000, 80, 'teh.jpg'),
(4, 'Buku Pemrograman', 'Buku panduan lengkap pemrograman web', 120000, 15, 'buku.jpg'),
(5, 'Panci Stainless', 'Panci berkualitas tinggi anti lengket', 250000, 20, 'panci.jpg');

-- Insert Sample Users
-- Password: password123 (hashed dengan bcrypt)
-- $2y$10$YQv8uOvVW3DteA5id0ziO.MxWy89IB/Ec6C7vN0o3g9Bl2MQ2eTMa
INSERT INTO users (nama, email, password, role) VALUES
('Admin User', 'admin@keranjangku.com', '$2y$10$YQv8uOvVW3DteA5id0ziO.MxWy89IB/Ec6C7vN0o3g9Bl2MQ2eTMa', 'admin'),
('Kasir User', 'kasir@keranjangku.com', '$2y$10$YQv8uOvVW3DteA5id0ziO.MxWy89IB/Ec6C7vN0o3g9Bl2MQ2eTMa', 'kasir'),
('Customer User', 'customer@keranjangku.com', '$2y$10$YQv8uOvVW3DteA5id0ziO.MxWy89IB/Ec6C7vN0o3g9Bl2MQ2eTMa', 'pelanggan');

-- Create Views untuk reporting (optional)
CREATE VIEW v_pesanan_detail AS
SELECT 
    p.id_pesanan,
    p.tanggal_pesan,
    p.total,
    p.status,
    u.nama AS nama_customer,
    u.email AS email_customer,
    k.nama AS nama_kasir,
    p.metode_pembayaran,
    p.alamat_pengiriman
FROM pesanan p
JOIN users u ON p.id_user = u.id_user
LEFT JOIN users k ON p.id_kasir = k.id_user;

-- Create indexes untuk performa
CREATE INDEX idx_produk_kategori_harga ON produk(id_kategori, harga);
CREATE INDEX idx_pesanan_user_tanggal ON pesanan(id_user, tanggal_pesan);
CREATE INDEX idx_pesanan_status_tanggal ON pesanan(status, tanggal_pesan);

-- Grants (Sesuaikan dengan environment Anda)
-- CREATE USER 'keranjangku_user'@'localhost' IDENTIFIED BY 'secure_password';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON keranjangku_db.* TO 'keranjangku_user'@'localhost';
-- FLUSH PRIVILEGES;

-- Display tables created
SHOW TABLES;
