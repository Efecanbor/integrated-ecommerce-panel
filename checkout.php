<?php 
require_once 'config/db.php';

// Telegram Ayarları (Kendi bilgilerinle doldur)
$botToken = "BURAYA_BOT_TOKEN_GELECEK"; 
$chatId   = "BURAYA_CHAT_ID_GELECEK"; 

if (!isset($_GET['product_id'])) { header("Location: shop.php"); exit; }
$product_id = $_GET['product_id'];

// Ürün ve Stok Kontrolü
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND stock_quantity > 0");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) { header("Location: shop.php?error=notfound"); exit; }

$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['customer_name'];
    $email = $_POST['customer_email'];

    try {
        $pdo->beginTransaction();
        
        // 1. Siparişi Oluştur
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, total_amount, order_status) VALUES (?, ?, ?, 'Tamamlandı')");
        $stmt->execute([$name, $email, $product['price']]);
        $order_id = $pdo->lastInsertId();

        // 2. Ürün-Sipariş İlişkisi
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, 1, ?)");
        $stmt->execute([$order_id, $product_id, $product['price']]);

        // 3. Stok Güncelleme
        $stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - 1 WHERE id = ?");
        $stmt->execute([$product_id]);

        // 4. TELEGRAM BİLDİRİMİ (İşin Teknolojik Şovu)
        $messageText = "🚀 YENİ SİPARİŞ ALINDI! \n\n" . 
                       "👤 Müşteri: " . $name . "\n" .
                       "📧 E-posta: " . $email . "\n" .
                       "📦 Ürün: " . $product['product_name'] . "\n" .
                       "💰 Tutar: " . number_format($product['price'], 2) . " TL\n" .
                       "📍 Durum: Yönetim panelinden kontrol ediniz.";

        // API İsteği (file_get_contents ile en sade ve hızlı yöntem)
        @file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode($messageText));

        $pdo->commit();
        $success = true;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("İşlem Başarısız: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenli Ödeme | Efe Can Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; color: #334155; }
        .checkout-wrapper { max-width: 1000px; margin: 60px auto; }
        .glass-card { background: #fff; border: none; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
        .product-info-box { background: #f1f5f9; border-radius: 20px; padding: 25px; }
        .card-icons i { font-size: 1.8rem; color: #cbd5e1; transition: 0.3s; }
        .card-icons i.active-visa { color: #1a1f71; }
        .card-icons i.active-master { color: #eb001b; }
        .btn-complete { border-radius: 15px; padding: 18px; font-weight: 700; font-size: 1.1rem; }
    </style>
</head>
<body>

<div class="container checkout-wrapper">
    <?php if($success): ?>
        <div class="glass-card text-center p-5">
            <div class="mb-4 text-success"><i class="bi bi-bag-check-fill" style="font-size: 5rem;"></i></div>
            <h1 class="fw-bold">Teşekkürler, <?php echo htmlspecialchars($name); ?>!</h1>
            <p class="lead text-muted">Siparişiniz başarıyla alındı. Telegram üzerinden yöneticiye bildirim gönderildi.</p>
            <a href="shop.php" class="btn btn-primary btn-lg rounded-pill px-5 mt-4">Alışverişe Devam Et</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="product-info-box shadow-sm">
                    <h5 class="fw-bold mb-4">Sipariş Özeti</h5>
                    <div class="text-center mb-4">
                        <img src="uploads/<?php echo $product['image_url']; ?>" class="rounded-4 mb-3 shadow-sm" style="width: 100%; height: 200px; object-fit: cover;">
                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($product['product_name']); ?></h6>
                    </div>
                    <hr class="opacity-10">
                    <div class="d-flex justify-content-between fs-4 fw-bold text-dark border-top pt-3">
                        <span>Toplam</span>
                        <span><?php echo number_format($product['price'], 2); ?> TL</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="glass-card p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-primary">Güvenli Ödeme</h4>
                        <div class="card-icons">
                            <i class="bi bi-credit-card-2-front me-2" id="visa-icon"></i>
                            <i class="bi bi-credit-card-2-back" id="master-icon"></i>
                        </div>
                    </div>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">AD SOYAD</label>
                                <input type="text" name="customer_name" class="form-control" placeholder="Efe Can Bor" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">E-POSTA</label>
                                <input type="email" name="customer_email" class="form-control" placeholder="efe@test.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">KART NUMARASI</label>
                                <input type="text" id="card_no" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">SON KULLANMA</label>
                                <input type="text" id="exp_date" class="form-control" placeholder="AA/YY" maxlength="5" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">CVC</label>
                                <input type="text" class="form-control" placeholder="***" maxlength="3" required>
                            </div>
                        </div>

                        <div class="mt-4 pt-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="check1" required>
                                <label class="form-check-label small" for="check1">
                                    <a href="javascript:void(0)" class="text-primary fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#mssModal">Mesafeli Satış Sözleşmesi</a>'ni onaylıyorum.
                                </label>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="check2" required>
                                <label class="form-check-label small" for="check2">
                                    <a href="javascript:void(0)" class="text-primary fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#kvkkModal">KVKK Aydınlatma Metni</a>'ni kabul ediyorum.
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-complete w-100 shadow-lg">
                            ÖDEMEYİ TAMAMLA <i class="bi bi-shield-lock ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="mssModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg"><div class="modal-content p-4"><h6>Mesafeli Satış Sözleşmesi</h6><p>Tüketici hakları ve iade koşulları...</p></div></div></div>
<div class="modal fade" id="kvkkModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg"><div class="modal-content p-4"><h6>KVKK Metni</h6><p>Verileriniz güvenle saklanmaktadır...</p></div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const cardInput = document.getElementById('card_no');
cardInput.addEventListener('input', function (e) {
    let val = e.target.value.replace(/\D/g, '');
    let formatted = val.match(/.{1,4}/g)?.join(' ') || '';
    e.target.value = formatted;
    document.getElementById('visa-icon').classList.toggle('active-visa', val.startsWith('4'));
    document.getElementById('master-icon').classList.toggle('active-master', val.startsWith('5'));
});
document.getElementById('exp_date').addEventListener('input', function (e) {
    let val = e.target.value.replace(/\D/g, '');
    e.target.value = val.length > 2 ? val.substring(0,2) + '/' + val.substring(2,4) : val;
});
</script>
</body>
</html>