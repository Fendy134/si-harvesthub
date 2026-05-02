<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getConnection();

// Statistik
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$pending_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'menunggu_verifikasi'")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total_harga) as total FROM orders WHERE status IN ('diverifikasi', 'selesai')")->fetch_assoc()['total'] ?? 0;

// Pesanan terbaru
$recent_orders = $conn->query("SELECT o.*, u.nama, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Harvest Hub</title>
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
        <h2>Dashboard Admin</h2>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>
        
        <!-- Statistik Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Produk</h3>
                <p class="stat-number"><?= $total_products ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Pesanan</h3>
                <p class="stat-number"><?= $total_orders ?></p>
            </div>
            <div class="stat-card">
                <h3>Menunggu Verifikasi</h3>
                <p class="stat-number"><?= $pending_orders ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Pendapatan</h3>
                <p class="stat-number">Rp <?= number_format($total_revenue, 0, ',', '.') ?></p>
            </div>
        </div>
        
        <!-- Pesanan Terbaru -->
        <h3 style="margin-top: 30px;">Pesanan Terbaru</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $recent_orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['nama']) ?></td>
                    <td>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                    <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    <td>
                        <a href="admin_order_detail.php?id=<?= $order['id'] ?>" class="btn btn-small">Detail</a>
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
