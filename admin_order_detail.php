<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$conn = getConnection();

// Ambil detail order
$stmt = $conn->prepare("SELECT o.*, u.nama, u.email, u.telepon, u.alamat FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order) {
    header("Location: admin_orders.php");
    exit();
}

// Ambil items
$stmt = $conn->prepare("SELECT oi.*, p.nama_produk FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();

// Update status
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    
    header("Location: admin_order_detail.php?id=$order_id");
    exit();
}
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
        <h2>Detail Pesanan #<?= $order_id ?></h2>
        <a href="admin_orders.php" class="btn">← Kembali</a>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 20px;">
            <div>
                <!-- Info Pembeli -->
                <div class="info-box">
                    <h3>Informasi Pembeli</h3>
                    <p><strong>Nama:</strong> <?= htmlspecialchars($order['nama']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                    <p><strong>Telepon:</strong> <?= htmlspecialchars($order['telepon']) ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars($order['alamat']) ?></p>
                </div>
                
                <!-- Items -->
                <h3 style="margin-top: 20px;">Item Pesanan</h3>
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
                            <td><?= $item['jumlah'] ?></td>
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
            </div>
            
            <div>
                <!-- Info Pesanan -->
                <div class="info-box">
                    <h3>Informasi Pesanan</h3>
                    <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($order['metode_pembayaran']) ?></p>
                    <p><strong>Status:</strong> <span class="badge badge-<?= $order['status'] ?>"><?= ucfirst(str_replace('_', ' ', $order['status'])) ?></span></p>
                    <?php if($order['catatan']): ?>
                        <p><strong>Catatan:</strong> <?= htmlspecialchars($order['catatan']) ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- Update Status -->
                <div class="info-box" style="margin-top: 20px;">
                    <h3>Update Status</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <select name="status" required>
                                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="menunggu_verifikasi" <?= $order['status'] == 'menunggu_verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                                <option value="diverifikasi" <?= $order['status'] == 'diverifikasi' ? 'selected' : '' ?>>Diverifikasi</option>
                                <option value="selesai" <?= $order['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="dibatalkan" <?= $order['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-primary btn-block">Update Status</button>
                    </form>
                </div>
            </div>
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
