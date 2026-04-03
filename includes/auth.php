<?php
// Eğer oturum zaten başlamamışsa başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * GÜVENLİK KONTROLÜ
 * Bu dosya admin panelindeki dosyalara (index.php, products.php vb.) 
 * yetkisiz girişi engellemek için kullanılır.
 */

if (!isset($_SESSION['admin_id'])) {
    // Kullanıcı giriş yapmamışsa login sayfasına yönlendir
    header("Location: login.php");
    exit;
}

// Opsiyonel: Oturumun süresini veya IP adresini burada kontrol ederek 
// güvenliği bir katman daha artırabilirsin.
?>