<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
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
        $gambar = 'no-image.jpg'; // Default
        
        // Upload gambar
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
        
        // Insert ke database jika tidak ada error
        if(empty($error)) {
            $conn = getConnection();
            $stmt = $conn->prepare("INSERT INTO products (nama_produk, deskripsi, harga, stok, satuan, kategori, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdisss", $nama_produk, $deskripsi, $harga, $stok, $satuan, $kategori, $gambar);
            
            if($stmt->execute()) {
                $success = "Produk berhasil ditambahkan!";
                // Reset form
                $_POST = [];
            } else {
                $error = "Terjadi kesalahan saat menyimpan produk.";
            }
            
            $stmt->close();
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Harvest Hub</title>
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
        <h2>Tambah Produk Baru</h2>
        <a href="admin_products.php" class="btn">← Kembali</a>
        
        <?php if($error): ?>
            <div class="alert alert-error" style="margin-top: 20px;"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success" style="margin-top: 20px;">
                <?= $success ?>
                <a href="admin_products.php">Lihat semua produk</a>
            </div>
        <?php endif; ?>
        
        <div class="checkout-right" style="max-width: 600px; margin-top: 20px;">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk *</label>
                    <input type="text" name="nama_produk" value="<?= htmlspecialchars($_POST['nama_produk'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="4"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Harga (Rp) *</label>
                    <input type="number" name="harga" value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>" min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Stok *</label>
                    <input type="number" name="stok" value="<?= htmlspecialchars($_POST['stok'] ?? '') ?>" min="0" required>
                </div>
                
                <div class="form-group">
                    <label>Satuan *</label>
                    <select name="satuan" required>
                        <option value="kg" <?= ($_POST['satuan'] ?? '') == 'kg' ? 'selected' : '' ?>>Kilogram (kg)</option>
                        <option value="gram" <?= ($_POST['satuan'] ?? '') == 'gram' ? 'selected' : '' ?>>Gram</option>
                        <option value="liter" <?= ($_POST['satuan'] ?? '') == 'liter' ? 'selected' : '' ?>>Liter</option>
                        <option value="pcs" <?= ($_POST['satuan'] ?? '') == 'pcs' ? 'selected' : '' ?>>Pieces (pcs)</option>
                        <option value="ikat" <?= ($_POST['satuan'] ?? '') == 'ikat' ? 'selected' : '' ?>>Ikat</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Padi" <?= ($_POST['kategori'] ?? '') == 'Padi' ? 'selected' : '' ?>>Padi</option>
                        <option value="Jagung" <?= ($_POST['kategori'] ?? '') == 'Jagung' ? 'selected' : '' ?>>Jagung</option>
                        <option value="Sayuran" <?= ($_POST['kategori'] ?? '') == 'Sayuran' ? 'selected' : '' ?>>Sayuran</option>
                        <option value="Buah" <?= ($_POST['kategori'] ?? '') == 'Buah' ? 'selected' : '' ?>>Buah</option>
                        <option value="Rempah" <?= ($_POST['kategori'] ?? '') == 'Rempah' ? 'selected' : '' ?>>Rempah</option>
                        <option value="Umbi" <?= ($_POST['kategori'] ?? '') == 'Umbi' ? 'selected' : '' ?>>Umbi</option>
                        <option value="Lainnya" <?= ($_POST['kategori'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Gambar Produk (JPG, PNG, GIF - Max 2MB)</label>
                    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                    <small style="color: #666;">Jika tidak diupload, akan menggunakan gambar default.</small>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Simpan Produk</button>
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
