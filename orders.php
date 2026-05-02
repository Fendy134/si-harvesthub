<?php
session_start();
require_once 'config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];

// Ambil semua pesanan user
$stmt = $conn->prepare("SELECT o.*, p.status as payment_status FROM orders o LEFT JOIN payments p ON o.id = p.order_id WHERE o.user_id = ? ORDER BY o.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Harvest Hub</title>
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
                    <a href="cart.php">🛒 Keranjang</a>
                    <a href="orders.php">Pesanan Saya</a>
                    <a href="logout.php">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container" style="margin-top: 30px;">
        <h2>Pesanan Saya</h2>
        
        <?php if($orders->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                        <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span></td>
                        <td><span class="badge badge-<?= $order['payment_status'] ?>"><?= ucfirst($order['payment_status'] ?? 'pending') ?></span></td>
                        <td>
                            <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-small">Detail</a>
                            <?php if($order['status'] == 'pending' || $order['payment_status'] != 'verified'): ?>
                                <a href="upload_bukti.php?order_id=<?= $order['id'] ?>" class="btn btn-small btn-primary">Upload Bukti</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                Anda belum memiliki pesanan. <a href="products.php">Belanja sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Harvest Hub. Platform Jual-Beli Hasil Panen.</p>
        </div>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
