<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getConnection();
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Harvest Hub</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1>🌾 Harvest Hub - Admin</h1>
                <nav>
                    <a href="dashboard_admin.php">Dashboard</a>
                    <a href="admin_products.php">Kelola Produk</a>
                    <a href="admin_orders.php">Kelola Pesanan</a>
                    <a href="admin_payments.php">Verifikasi Pembayaran</a>
                    <a href="logout.php">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container" style="margin-top: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Kelola Produk</h2>
            <a href="admin_product_add.php" class="btn btn-primary">+ Tambah Produk</a>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($product = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= htmlspecialchars($product['nama_produk']) ?></td>
                    <td><?= htmlspecialchars($product['kategori']) ?></td>
                    <td>Rp <?= number_format($product['harga'], 0, ',', '.') ?></td>
                    <td><?= $product['stok'] ?> <?= $product['satuan'] ?></td>
                    <td>
                        <a href="admin_product_edit.php?id=<?= $product['id'] ?>" class="btn btn-small">Edit</a>
                        <a href="admin_product_delete.php?id=<?= $product['id'] ?>" class="btn btn-small btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Harvest Hub. Platform Jual-Beli Hasil Panen.</p>
        </div>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
