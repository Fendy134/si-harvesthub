<?php
session_start();
require_once 'config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$quantity = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

if($product_id > 0) {
    $conn = getConnection();
    
    // Cek produk ada dan stok cukup
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND stok >= ?");
    $stmt->bind_param("ii", $product_id, $quantity);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if($product) {
        // Inisialisasi cart jika belum ada
        if(!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Tambah atau update quantity
        if(isset($_SESSION['cart'][$product_id])) {
            $new_qty = $_SESSION['cart'][$product_id] + $quantity;
            if($new_qty <= $product['stok']) {
                $_SESSION['cart'][$product_id] = $new_qty;
            }
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        
        $_SESSION['success_message'] = "Produk berhasil ditambahkan ke keranjang!";
    }
    
    $conn->close();
}

header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'products.php'));
exit();
?>
