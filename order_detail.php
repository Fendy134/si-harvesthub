<?php
session_start();
require_once 'config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$conn = getConnection();

// Ambil detail order
$stmt = $conn->prepare("SELECT o.*, p.bukti_transfer, p.status as payment_status FROM orders o LEFT JOIN payments p ON o.id = p.order_id WHERE o.id = ? AND o.user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order) {
    header("Location: orders.php");
    exit();
}

// Ambil items
$stmt = $conn->prepare("SELECT oi.*, p.nama_produk, p.satuan FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $order_id ?> - Harvest Hub</title>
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
        <h2>Detail Pesanan #<?= $order_id ?></h2>
        <a href="orders.php" class="btn">← Kembali ke Pesanan</a>
        
        <div class="info-box" style="margin-top: 20px;">
            <h3>Status Pesanan</h3>
            <p><strong>Status:</strong> <span class="badge badge-<?= $order['status'] ?>"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span></p>
            <p><strong>Status Pembayaran:</strong> <span class="badge badge-<?= $order['payment_status'] ?? 'pending' ?>"><?= ucfirst($order['payment_status'] ?? 'pending') ?></span></p>
            <p><strong>Tanggal Pesanan:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
            <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($order['metode_pembayaran']) ?></p>
            <?php if($order['catatan']): ?>
                <p><strong>Catatan:</strong> <?= htmlspecialchars($order['catatan']) ?></p>
            <?php endif; ?>
        </div>
        
        <h3 style="margin-top: 30px;">Item Pesanan</h3>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = $items->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td><?= $item['jumlah'] ?> <?= $item['satuan'] ?></td>
                    <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></strong></td>
                </tr>
            </tfoot>
        </table>
        
        <?php if($order['status'] == 'pending' || $order['payment_status'] != 'verified'): ?>
            <div style="margin-top: 20px; text-align: right;">
                <a href="upload_bukti.php?order_id=<?= $order_id ?>" class="btn btn-primary">Upload Bukti Pembayaran</a>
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
