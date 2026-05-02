<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getConnection();

// Ambil pembayaran yang menunggu verifikasi
$sql = "SELECT p.*, o.id as order_id, o.total_harga, o.status as order_status, u.nama, u.email 
        FROM payments p 
        JOIN orders o ON p.order_id = o.id 
        JOIN users u ON o.user_id = u.id 
        WHERE p.status = 'pending' AND p.bukti_transfer IS NOT NULL
        ORDER BY p.tanggal_upload DESC";
$payments = $conn->query($sql);

// Proses verifikasi
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $payment_id = intval($_POST['payment_id']);
    $order_id = intval($_POST['order_id']);
    $action = $_POST['action'];
    $catatan = trim($_POST['catatan'] ?? '');
    
    if($action == 'verify') {
        // Verifikasi pembayaran
        $stmt = $conn->prepare("UPDATE payments SET status = 'verified', catatan_admin = ?, verified_at = NOW() WHERE id = ?");
        $stmt->bind_param("si", $catatan, $payment_id);
        $stmt->execute();
        
        // Update status order
        $stmt = $conn->prepare("UPDATE orders SET status = 'diverifikasi' WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        
        $success = "Pembayaran berhasil diverifikasi!";
    } elseif($action == 'reject') {
        // Tolak pembayaran
        $stmt = $conn->prepare("UPDATE payments SET status = 'rejected', catatan_admin = ? WHERE id = ?");
        $stmt->bind_param("si", $catatan, $payment_id);
        $stmt->execute();
        
        $error = "Pembayaran ditolak.";
    }
    
    // Refresh data
    $payments = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Harvest Hub</title>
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
        <h2>Verifikasi Pembayaran</h2>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if($payments->num_rows > 0): ?>
            <?php while($payment = $payments->fetch_assoc()): ?>
            <div class="payment-card">
                <div class="payment-info">
                    <h3>Pesanan #<?= $payment['order_id'] ?></h3>
                    <p><strong>Pembeli:</strong> <?= htmlspecialchars($payment['nama']) ?> (<?= htmlspecialchars($payment['email']) ?>)</p>
                    <p><strong>Total:</strong> Rp <?= number_format($payment['total_harga'], 0, ',', '.') ?></p>
                    <p><strong>Tanggal Upload:</strong> <?= date('d/m/Y H:i', strtotime($payment['tanggal_upload'])) ?></p>
                    
                    <div class="bukti-transfer">
                        <h4>Bukti Transfer:</h4>
                        <?php 
                        $ext = pathinfo($payment['bukti_transfer'], PATHINFO_EXTENSION);
                        if(in_array($ext, ['jpg', 'jpeg', 'png'])): 
                        ?>
                            <img src="uploads/bukti_transfer/<?= $payment['bukti_transfer'] ?>" style="max-width: 400px; border: 1px solid #ddd; padding: 5px;">
                        <?php else: ?>
                            <p><a href="uploads/bukti_transfer/<?= $payment['bukti_transfer'] ?>" target="_blank">Lihat File (<?= strtoupper($ext) ?>)</a></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <form method="POST" action="" class="payment-action">
                    <input type="hidden" name="payment_id" value="<?= $payment['id'] ?>">
                    <input type="hidden" name="order_id" value="<?= $payment['order_id'] ?>">
                    
                    <div class="form-group">
                        <label>Catatan Admin (Opsional)</label>
                        <textarea name="catatan" rows="2"></textarea>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" name="action" value="verify" class="btn btn-primary">✓ Verifikasi</button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger" onclick="return confirm('Tolak pembayaran ini?')">✗ Tolak</button>
                    </div>
                </form>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info">Tidak ada pembayaran yang menunggu verifikasi.</div>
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
