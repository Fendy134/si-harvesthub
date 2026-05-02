<?php
// Setup SQLite Database untuk Harvest Hub
// Jalankan file ini sekali untuk membuat database

require_once 'config/database_sqlite.php';

try {
    $db = getConnection();
    
    echo "<h2>🌾 Setup Database SQLite - Harvest Hub</h2>";
    echo "<p>Membuat database...</p>";
    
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
    ");
    echo "✅ Tabel users dibuat<br>";
    
    $db->exec("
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
    ");
    echo "✅ Tabel products dibuat<br>";
    
    $db->exec("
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
    ");
    echo "✅ Tabel orders dibuat<br>";
    
    $db->exec("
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
    ");
    echo "✅ Tabel order_items dibuat<br>";
    
    $db->exec("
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
    echo "✅ Tabel payments dibuat<br>";
    
    // Insert admin
    $password = password_hash('password', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT OR IGNORE INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Admin', 'admin@harvesthub.com', $password, 'admin']);
    echo "✅ Admin user dibuat (email: admin@harvesthub.com, password: password)<br>";
    
    // Insert sample products
    $products = [
        ['Beras Premium', 'Beras kualitas terbaik dari petani lokal', 15000, 100, 'kg', 'Padi', 'no-image.jpg'],
        ['Jagung Manis', 'Jagung segar hasil panen hari ini', 8000, 50, 'kg', 'Jagung', 'no-image.jpg'],
        ['Tomat Segar', 'Tomat merah segar dan berkualitas', 12000, 30, 'kg', 'Sayuran', 'no-image.jpg'],
        ['Cabai Merah', 'Cabai merah pedas pilihan', 45000, 20, 'kg', 'Sayuran', 'no-image.jpg'],
        ['Kentang', 'Kentang berkualitas untuk berbagai masakan', 18000, 40, 'kg', 'Sayuran', 'no-image.jpg']
    ];
    
    $stmt = $db->prepare("INSERT INTO products (nama_produk, deskripsi, harga, stok, satuan, kategori, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach($products as $product) {
        $stmt->execute($product);
    }
    echo "✅ Sample products dibuat (5 produk)<br>";
    
    echo "<br><h3 style='color: green;'>✅ Database berhasil dibuat!</h3>";
    echo "<p><strong>Langkah selanjutnya:</strong></p>";
    echo "<ol>";
    echo "<li>Rename file <code>config/database.php</code> menjadi <code>config/database_mysql.php</code></li>";
    echo "<li>Rename file <code>config/database_sqlite.php</code> menjadi <code>config/database.php</code></li>";
    echo "<li>Akses aplikasi: <a href='index.php'>index.php</a></li>";
    echo "</ol>";
    echo "<p><a href='index.php' style='padding: 10px 20px; background: #2e7d32; color: white; text-decoration: none; border-radius: 5px;'>Buka Aplikasi</a></p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
