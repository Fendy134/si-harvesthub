# 🚀 Alternatif Instalasi Database

Jika MySQL XAMPP terus bermasalah, gunakan alternatif ini:

---

## ✅ OPSI 1: Pakai Laragon (RECOMMENDED)

### Kenapa Laragon?
- ✅ Lebih stabil dari XAMPP
- ✅ Auto-start tanpa error
- ✅ Sudah include MySQL/MariaDB
- ✅ Lebih ringan

### Download & Install:
1. Download: https://laragon.org/download/
2. Install (Next-next aja)
3. Start Laragon
4. MySQL langsung jalan!

### Setup Harvest Hub di Laragon:
1. Copy folder `harvest-hub` ke `C:\laragon\www\`
2. Buka browser: `http://localhost/harvest-hub/`
3. Import database via phpMyAdmin: `http://localhost/phpmyadmin/`

---

## ✅ OPSI 2: Pakai WAMP Server

### Download & Install:
1. Download: https://www.wampserver.com/en/
2. Install
3. Start WAMP
4. MySQL auto jalan

---

## ✅ OPSI 3: Pakai SQLite (Tanpa MySQL!)

Tidak perlu MySQL sama sekali! Gunakan SQLite (database file).

### Langkah:

1. **Install PHP SQLite Extension** (biasanya sudah ada di XAMPP)

2. **Ganti file `config/database.php`:**

```php
<?php
// Konfigurasi SQLite
define('DB_FILE', __DIR__ . '/../database.sqlite');

// Koneksi SQLite
function getConnection() {
    try {
        $db = new PDO('sqlite:' . DB_FILE);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    } catch(PDOException $e) {
        die("Koneksi gagal: " . $e->getMessage());
    }
}
?>
```

3. **Convert database.sql ke SQLite:**

Buat file `create_sqlite.php`:

```php
<?php
require_once 'config/database.php';

$db = getConnection();

// Create tables
$db->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    telepon TEXT,
    alamat TEXT,
    role TEXT DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama_produk TEXT NOT NULL,
    deskripsi TEXT,
    harga REAL NOT NULL,
    stok INTEGER NOT NULL DEFAULT 0,
    satuan TEXT DEFAULT 'kg',
    kategori TEXT,
    gambar TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    total_harga REAL NOT NULL,
    status TEXT DEFAULT 'pending',
    metode_pembayaran TEXT,
    catatan TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    jumlah INTEGER NOT NULL,
    harga REAL NOT NULL,
    subtotal REAL NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    bukti_transfer TEXT,
    tanggal_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
    status TEXT DEFAULT 'pending',
    catatan_admin TEXT,
    verified_at DATETIME,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
");

// Insert admin
$password = password_hash('password', PASSWORD_DEFAULT);
$db->exec("INSERT INTO users (nama, email, password, role) VALUES ('Admin', 'admin@harvesthub.com', '$password', 'admin')");

// Insert sample products
$db->exec("
INSERT INTO products (nama_produk, deskripsi, harga, stok, satuan, kategori, gambar) VALUES
('Beras Premium', 'Beras kualitas terbaik dari petani lokal', 15000, 100, 'kg', 'Padi', 'beras.jpg'),
('Jagung Manis', 'Jagung segar hasil panen hari ini', 8000, 50, 'kg', 'Jagung', 'jagung.jpg'),
('Tomat Segar', 'Tomat merah segar dan berkualitas', 12000, 30, 'kg', 'Sayuran', 'tomat.jpg'),
('Cabai Merah', 'Cabai merah pedas pilihan', 45000, 20, 'kg', 'Sayuran', 'cabai.jpg'),
('Kentang', 'Kentang berkualitas untuk berbagai masakan', 18000, 40, 'kg', 'Sayuran', 'kentang.jpg')
");

echo "Database SQLite berhasil dibuat!";
?>
```

4. **Jalankan:** `http://localhost/harvest-hub/create_sqlite.php`

5. **Selesai!** Aplikasi jalan tanpa MySQL!

---

## ✅ OPSI 4: Pakai MySQL Portable

Download MySQL Portable (tanpa install):
1. Download: https://dev.mysql.com/downloads/mysql/
2. Extract ke folder
3. Jalankan `mysqld.exe`
4. Connect dari PHP

---

## 💡 Rekomendasi Saya:

**Untuk pemula:** Pakai **Laragon** (paling mudah)
**Untuk cepat:** Pakai **SQLite** (tanpa ribet)
**Untuk production:** Pakai **MySQL** yang proper

---

Pilih salah satu dan kasih tau hasilnya! 😊
