<?php
session_start();
require_once 'config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$conn = getConnection();

// Validasi order
$stmt = $conn->prepare("SELECT o.*, p.bukti_transfer, p.status as payment_status FROM orders o LEFT JOIN payments p ON o.id = p.order_id WHERE o.id = ? AND o.user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order) {
    header("Location: orders.php");
    exit();
}

$success = '';
$error = '';

// Proses upload
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['bukti_transfer']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $new_filename = 'bukti_' . $order_id . '_' . time() . '.' . $ext;
            $upload_path = 'uploads/bukti_transfer/' . $new_filename;
            
            if(move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], $upload_path)) {
                // Update payment
                $stmt = $conn->prepare("UPDATE payments SET bukti_transfer = ? WHERE order_id = ?");
                $stmt->bind_param("si", $new_filename, $order_id);
                $stmt->execute();
                
                // Update order status
                $stmt = $conn->prepare("UPDATE orders SET status = 'menunggu_verifikasi' WHERE id = ?");
                $stmt->bind_param("i", $order_id);
                $stmt->execute();
                
                $success = "Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.";
                
                // Refresh data
                $stmt = $conn->prepare("SELECT o.*, p.bukti_transfer, p.status as payment_status FROM orders o LEFT JOIN payments p ON o.id = p.order_id WHERE o.id = ?");
                $stmt->bind_param("i", $order_id);
                $stmt->execute();
                $order = $stmt->get_result()->fetch_assoc();
            } else {
                $error = "Gagal mengupload file.";
            }
        } else {
            $error = "Format file tidak didukung. Gunakan JPG, PNG, atau PDF.";
        }
    } else {
        $error = "Silakan pilih file untuk diupload.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran - Harvest Hub</title>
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
        <h2>Upload Bukti Pembayaran</h2>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="info-box">
            <h3>Informasi Pesanan #<?= $order_id ?></h3>
            <p><strong>Total:</strong> Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></p>
            <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($order['metode_pembayaran']) ?></p>
            <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
        </div>
        
        <?php if($order['metode_pembayaran'] == 'Transfer Bank'): ?>
            <div class="info-box" style="background: #e3f2fd; margin-top: 20px;">
                <h3>Informasi Transfer Bank</h3>
                <p><strong>Bank:</strong> BCA</p>
                <p><strong>No. Rekening:</strong> 1234567890</p>
                <p><strong>Atas Nama:</strong> Harvest Hub</p>
                <p><strong>Jumlah Transfer:</strong> Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></p>
            </div>
        <?php endif; ?>
        
        <?php if($order['bukti_transfer']): ?>
            <div class="info-box" style="margin-top: 20px;">
                <h3>Bukti Pembayaran yang Sudah Diupload</h3>
                <p>File: <?= htmlspecialchars($order['bukti_transfer']) ?></p>
                <p>Status: <?= $order['payment_status'] == 'verified' ? 'Terverifikasi' : 'Menunggu Verifikasi' ?></p>
                <?php if(in_array(pathinfo($order['bukti_transfer'], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])): ?>
                    <img src="uploads/bukti_transfer/<?= $order['bukti_transfer'] ?>" style="max-width: 400px; margin-top: 10px;">
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php if($order['status'] != 'diverifikasi' && $order['status'] != 'selesai'): ?>
            <div style="margin-top: 30px;">
                <h3><?= $order['bukti_transfer'] ? 'Upload Ulang Bukti Pembayaran' : 'Upload Bukti Pembayaran' ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Pilih File (JPG, PNG, atau PDF)</label>
                        <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Bukti</button>
                    <a href="orders.php" class="btn">Kembali ke Pesanan</a>
                </form>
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
