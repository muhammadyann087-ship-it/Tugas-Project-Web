-- Membuat database inventaris barang
CREATE DATABASE IF NOT EXISTS db_inventaris;
USE db_inventaris;

-- Tabel kategori barang
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

-- Tabel barang
CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_barang VARCHAR(150) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    status ENUM('Tersedia', 'Habis') NOT NULL DEFAULT 'Tersedia',
    gambar VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE CASCADE
);

-- Tabel user untuk login admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Data awal kategori
INSERT INTO kategori (nama_kategori) VALUES 
('Elektronik'),
('Alat Tulis Kantor'),
('Furniture');

-- Data awal barang
INSERT INTO barang (id_kategori, nama_barang, stok, status) VALUES 
(1, 'Laptop Asus', 10, 'Tersedia'),
(2, 'Kertas A4', 0, 'Habis'),
(3, 'Meja Kerja', 5, 'Tersedia');

-- Akun admin default (password: admin123)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');