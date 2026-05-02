<?php
session_start();
require_once 'config/database.php';

$conn = getConnection();

// Filter
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query produk
$sql = "SELECT * FROM products WHERE stok > 0";
$params = [];
$types = '';

if($kategori) {
    $sql .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= 's';
}

if($search) {
    $sql .= " AND (nama_produk LIKE ? OR deskripsi LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

$sql .= " ORDER BY created_at DESC";

if($params) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = $conn->query($sql);
}

// Ambil kategori untuk filter
$categories = $conn->query("SELECT DISTINCT kategori FROM products WHERE kategori IS NOT NULL ORDER BY kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Harvest Hub</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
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

    <div class="container" style="margin-top: 30px;">
        <h2>Semua Produk</h2>
        
        <!-- Filter & Search -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
                    
                    <select name="kategori">
                        <option value="">Semua Kategori</option>
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['kategori'] ?>" <?= $kategori == $cat['kategori'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    
                    <button type="submit" class="btn">Filter</button>
                    <?php if($kategori || $search): ?>
                        <a href="products.php" class="btn">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- Products Grid -->
        <div class="products-grid">
            <?php if($products->num_rows > 0): ?>
                <?php while($product = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="uploads/products/<?= $product['gambar'] ?>" alt="<?= $product['nama_produk'] ?>" onerror="this.src='assets/img/no-image.png'">
                    </div>
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['nama_produk']) ?></h3>
                        <p class="category"><?= htmlspecialchars($product['kategori']) ?></p>
                        <p class="description"><?= htmlspecialchars($product['deskripsi']) ?></p>
                        <div class="product-footer">
                            <span class="price">Rp <?= number_format($product['harga'], 0, ',', '.') ?>/<?= $product['satuan'] ?></span>
                            <span class="stock">Stok: <?= $product['stok'] ?> <?= $product['satuan'] ?></span>
                        </div>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-small">Tambah ke Keranjang</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-small">Login untuk Membeli</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Tidak ada produk yang ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Harvest Hub. Platform Jual-Beli Hasil Panen.</p>
        </div>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
