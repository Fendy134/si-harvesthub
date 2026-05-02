<?php
session_start();
require_once 'config/database.php';

// Cek login admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($product_id > 0) {
    $conn = getConnection();
    
    // Ambil data produk untuk hapus gambar
    $stmt = $conn->prepare("SELECT gambar FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if($product) {
        // Hapus gambar jika bukan default
        if($product['gambar'] != 'no-image.jpg' && file_exists('uploads/products/' . $product['gambar'])) {
            unlink('uploads/products/' . $product['gambar']);
        }
        
        // Hapus produk dari database
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
    }
    
    $conn->close();
}

header("Location: admin_products.php");
exit();
?>
