<?php
session_start();
require_once 'config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek cart kosong
if(empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Hitung total
$cart_items = [];
$total = 0;

$ids = array_keys($_SESSION['cart']);
$ids_string = implode(',', $ids);
$sql = "SELECT * FROM products WHERE id IN ($ids_string)";
$result = $conn->query($sql);

while($product = $result->fetch_assoc()) {
    $product['quantity'] = $_SESSION['cart'][$product['id']];
    $product['subtotal'] = $product['harga'] * $product['quantity'];
    $total += $product['subtotal'];
    $cart_items[] = $product;
}

// Proses checkout
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $catatan = trim($_POST['catatan']);
    
    // Mulai transaksi
    $conn->begin_transaction();
    
    try {
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_harga, metode_pembayaran, catatan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idss", $user_id, $total, $metode_pembayaran, $catatan);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // Insert order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
        
        foreach($cart_items as $item) {
            $stmt->bind_param("iiidd", $order_id, $item['id'], $item['quantity'], $item['harga'], $item['subtotal']);
            $stmt->execute();
            
            // Update stok
            $new_stok = $item['stok'] - $item['quantity'];
            $update_stmt = $conn->prepare("UPDATE products SET stok = ? WHERE id = ?");
            $update_stmt->bind_param("ii", $new_stok, $item['id']);
            $update_stmt->execute();
        }
        
        // Insert payment record
        $stmt = $conn->prepare("INSERT INTO payments (order_id) VALUES (?)");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        
        $conn->commit();
        
        // Kosongkan cart
        $_SESSION['cart'] = [];
        
        // Redirect ke halaman upload bukti
        header("Location: upload_bukti.php?order_id=$order_id");
        exit();
        
    } catch(Exception $e) {
        $conn->rollback();
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Harvest Hub</title>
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
        <h2>Checkout</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="checkout-left">
                <h3>Informasi Pengiriman</h3>
                <div class="info-box">
                    <p><strong>Nama:</strong> <?= htmlspecialchars($user['nama']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Telepon:</strong> <?= htmlspecialchars($user['telepon']) ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars($user['alamat']) ?></p>
                </div>
                
                <h3>Ringkasan Pesanan</h3>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                            <td><?= $item['quantity'] ?> <?= $item['satuan'] ?></td>
                            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"><strong>Total</strong></td>
                            <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="checkout-right">
                <h3>Metode Pembayaran</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Pilih Metode Pembayaran</label>
                        <select name="metode_pembayaran" required>
                            <option value="">-- Pilih --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="COD">COD (Cash on Delivery)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" rows="3" placeholder="Tambahkan catatan untuk pesanan Anda"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Proses Pesanan</button>
                </form>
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
