<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$conn = getConnection();

// Ambil data produk
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if(!$product) {
    header("Location: admin_products.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $satuan = trim($_POST['satuan']);
    $kategori = trim($_POST['kategori']);
    
    // Validasi
    if(empty($nama_produk) || $harga <= 0 || $stok < 0) {
        $error = "Nama produk, harga, dan stok wajib diisi dengan benar!";
    } else {
        $gambar = $product['gambar']; // Gunakan gambar lama
        
        // Upload gambar baru jika ada
        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)) {
                // Cek ukuran (max 2MB)
                if($_FILES['gambar']['size'] <= 2097152) {
                    $new_filename = 'product_' . time() . '_' . uniqid() . '.' . $ext;
                    $upload_path = 'uploads/products/' . $new_filename;
                    
                    if(move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                        // Hapus gambar lama jika bukan default
                        if($product['gambar'] != 'no-image.jpg' && file_exists('uploads/products/' . $product['gambar'])) {
                            unlink('uploads/products/' . $product['gambar']);
                        }
                        $gambar = $new_filename;
                    } else {
                        $error = "Gagal mengupload gambar.";
                    }
                } else {
                    $error = "Ukuran gambar maksimal 2MB.";
                }
            } else {
                $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau GIF.";
            }
        }
        
        // Update ke database jika tidak ada error
        if(empty($error)) {
            $stmt = $conn->prepare("UPDATE products SET nama_produk = ?, deskripsi = ?, harga = ?, stok = ?, satuan = ?, kategori = ?, gambar = ? WHERE id = ?");
            $stmt->bind_param("ssdisssi", $nama_produk, $deskripsi, $harga, $stok, $satuan, $kategori, $gambar, $product_id);
            
            if($stmt->execute()) {
                $success = "Produk berhasil diupdate!";
                // Refresh data produk
                $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $product = $stmt->get_result()->fetch_assoc();
            } else {
                $error = "Terjadi kesalahan saat mengupdate produk.";
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Harvest Hub</title>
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
        <h2>Edit Produk</h2>
        <a href="admin_products.php" class="btn">← Kembali</a>
        
        <?php if($error): ?>
            <div class="alert alert-error" style="margin-top: 20px;"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success" style="margin-top: 20px;"><?= $success ?></div>
        <?php endif; ?>
        
        <div class="checkout-right" style="max-width: 600px; margin-top: 20px;">
            <!-- Preview Gambar -->
            <?php if($product['gambar']): ?>
                <div class="form-group">
                    <label>Gambar Saat Ini:</label>
                    <div style="margin-top: 10px;">
                        <img src="uploads/products/<?= $product['gambar'] ?>" 
                             alt="<?= htmlspecialchars($product['nama_produk']) ?>" 
                             style="max-width: 200px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;"
                             onerror="this.src='assets/img/no-image.png'">
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk *</label>
                    <input type="text" name="nama_produk" value="<?= htmlspecialchars($product['nama_produk']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="4"><?= htmlspecialchars($product['deskripsi']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Harga (Rp) *</label>
                    <input type="number" name="harga" value="<?= $product['harga'] ?>" min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Stok *</label>
                    <input type="number" name="stok" value="<?= $product['stok'] ?>" min="0" required>
                </div>
                
                <div class="form-group">
                    <label>Satuan *</label>
                    <select name="satuan" required>
                        <option value="kg" <?= $product['satuan'] == 'kg' ? 'selected' : '' ?>>Kilogram (kg)</option>
                        <option value="gram" <?= $product['satuan'] == 'gram' ? 'selected' : '' ?>>Gram</option>
                        <option value="liter" <?= $product['satuan'] == 'liter' ? 'selected' : '' ?>>Liter</option>
                        <option value="pcs" <?= $product['satuan'] == 'pcs' ? 'selected' : '' ?>>Pieces (pcs)</option>
                        <option value="ikat" <?= $product['satuan'] == 'ikat' ? 'selected' : '' ?>>Ikat</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Padi" <?= $product['kategori'] == 'Padi' ? 'selected' : '' ?>>Padi</option>
                        <option value="Jagung" <?= $product['kategori'] == 'Jagung' ? 'selected' : '' ?>>Jagung</option>
                        <option value="Sayuran" <?= $product['kategori'] == 'Sayuran' ? 'selected' : '' ?>>Sayuran</option>
                        <option value="Buah" <?= $product['kategori'] == 'Buah' ? 'selected' : '' ?>>Buah</option>
                        <option value="Rempah" <?= $product['kategori'] == 'Rempah' ? 'selected' : '' ?>>Rempah</option>
                        <option value="Umbi" <?= $product['kategori'] == 'Umbi' ? 'selected' : '' ?>>Umbi</option>
                        <option value="Lainnya" <?= $product['kategori'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Ganti Gambar (JPG, PNG, GIF - Max 2MB)</label>
                    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                    <small style="color: #666;">Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Update Produk</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Harvest Hub. Platform Jual-Beli Hasil Panen.</p>
        </div>
    </footer>
</body>
</html>
