<?php
session_start();
require_once 'config/database.php';

// Ambil semua produk
$conn = getConnection();
$sql = "SELECT * FROM products WHERE stok > 0 ORDER BY created_at DESC";
$products = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harvest Hub - Marketplace Hasil Panen</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <h1>🌾 Harvest Hub</h1>
                <nav>
                    <a href="index.php">Beranda</a>
                    <a href="products.php">Produk</a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="cart.php">🛒 Keranjang</a>
                        <a href="orders.php">Pesanan Saya</a>
                        <a href="logout.php">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                        <a href="register.php">Daftar</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>🌾 Selamat Datang di Harvest Hub</h2>
            <p>Platform jual-beli hasil panen langsung dari petani lokal</p>
            <p style="font-size: 1.1rem; margin-bottom: 2rem;">Produk segar, berkualitas, dan terpercaya</p>
            <a href="products.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">Belanja Sekarang</a>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <h2>Produk Terbaru</h2>
            <div class="products-grid">
                <?php while($product = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="uploads/products/<?= $product['gambar'] ?>" alt="<?= $product['nama_produk'] ?>" onerror="this.src='assets/img/no-image.png'">
                    </div>
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['nama_produk']) ?></h3>
                        <p class="category"><?= htmlspecialchars($product['kategori']) ?></p>
                        <p class="description"><?= htmlspecialchars(substr($product['deskripsi'], 0, 80)) ?>...</p>
                        <div class="product-footer">
                            <span class="price">Rp <?= number_format($product['harga'], 0, ',', '.') ?>/<?= $product['satuan'] ?></span>
                            <span class="stock">Stok: <?= $product['stok'] ?> <?= $product['satuan'] ?></span>
                        </div>
                        <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-small">Tambah ke Keranjang</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Harvest Hub. Platform Jual-Beli Hasil Panen.</p>
        </div>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
