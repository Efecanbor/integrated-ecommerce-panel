<?php
require_once 'includes/auth.php';
require_once 'config/db.php';

// URL'den gelen ID'yi alıyoruz
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Önce ürünün resim adını bulalım ki dosyayı klasörden de silelim (Temiz kod!)
    $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product && !empty($product['image_url'])) {
        $filePath = 'uploads/' . $product['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath); // Dosyayı sunucudan siler
        }
    }

    // 2. Veritabanından kaydı siliyoruz
    $delete = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($delete->execute([$id])) {
        header("Location: products.php?delete=success");
        exit;
    }
}
?>