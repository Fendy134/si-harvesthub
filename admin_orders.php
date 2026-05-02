<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getConnection();

// Filter status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT o.*, u.nama, u.email, u.telepon FROM orders o JOIN users u ON o.user_id = u.id";
if($status_filter) {
    $sql .= " WHERE o.status = ?";
}
$sql .= " ORDER BY o.created_at DESC";

if($status_filter) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $status_filter);
    $stmt->execute();
    $orders = $stmt->get_result();
} else {
    $orders = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Harvest Hub</title>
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
        <h2>Kelola Pesanan</h2>
        
        <!-- Filter -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-group">
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= $status_filter == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="menunggu_verifikasi" <?= $status_filter == 'menunggu_verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                        <option value="diverifikasi" <?= $status_filter == 'diverifikasi' ? 'selected' : '' ?>>Diverifikasi</option>
                        <option value="selesai" <?= $status_filter == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="dibatalkan" <?= $status_filter == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                    <button type="submit" class="btn">Filter</button>
                    <?php if($status_filter): ?>
                        <a href="admin_orders.php" class="btn">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pembeli</th>
                    <th>Kontak</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['nama']) ?></td>
                    <td><?= htmlspecialchars($order['telepon']) ?></td>
                    <td>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span></td>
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
