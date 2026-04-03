<?php
require_once 'includes/auth.php';
require_once 'config/db.php';

// Dosya başlıklarını ayarla (Excel/CSV olarak algılanması için)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=siparis_raporu_'.date('Y-m-d').'.csv');

// Çıktı akışını aç
$output = fopen('php://output', 'w');

// CSV Başlık Satırı (Türkçe karakter uyumu için BOM ekliyoruz)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($output, ['ID', 'Müşteri Adı', 'E-posta', 'Toplam Tutar', 'Durum', 'Tarih']);
fwrite($output, "sep=,\n"); // Excel'in sütunları otomatik ayırması için

// Verileri çek ve dosyaya yaz
$query = $pdo->query("SELECT id, customer_name, customer_email, total_amount, order_status, order_date FROM orders");
while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>