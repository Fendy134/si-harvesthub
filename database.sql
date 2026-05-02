-- Database Harvest Hub
DROP DATABASE IF EXISTS harvest_hub;
CREATE DATABASE harvest_hub;
USE harvest_hub;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telepon VARCHAR(20),
    alamat TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20) DEFAULT 'kg',
    kategori VARCHAR(50),
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'menunggu_verifikasi', 'diverifikasi', 'selesai', 'dibatalkan') DEFAULT 'pending',
    metode_pembayaran VARCHAR(50),
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Order Items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Tabel Payments
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    bukti_transfer VARCHAR(255),
    tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    catatan_admin TEXT,
    verified_at TIMESTAMP NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Insert Admin Default
INSERT INTO users (nama, email, password, role) VALUES 
('Admin', 'admin@harvesthub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password default: password

-- Insert Sample Products
INSERT INTO products (nama_produk, deskripsi, harga, stok, satuan, kategori, gambar) VALUES
('Beras Premium', 'Beras kualitas terbaik dari petani lokal', 15000, 100, 'kg', 'Padi', 'beras.jpg'),
('Jagung Manis', 'Jagung segar hasil panen hari ini', 8000, 50, 'kg', 'Jagung', 'jagung.jpg'),
('Tomat Segar', 'Tomat merah segar dan berkualitas', 12000, 30, 'kg', 'Sayuran', 'tomat.jpg'),
('Cabai Merah', 'Cabai merah pedas pilihan', 45000, 20, 'kg', 'Sayuran', 'cabai.jpg'),
('Kentang', 'Kentang berkualitas untuk berbagai masakan', 18000, 40, 'kg', 'Sayuran', 'kentang.jpg');
