<?php 
require_once 'includes/auth.php';
require_once 'config/db.php';

if (!isset($_GET['id'])) { header("Location: orders.php"); exit; }
$id = $_GET['id'];

// Sipariş Bilgisi
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

// Siparişe ait Ürünler (JOIN ile)
$itemsStmt = $pdo->prepare("SELECT oi.*, p.product_name 
                            FROM order_items oi 
                            JOIN products p ON oi.product_id = p.id 
                            WHERE oi.order_id = ?");
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

// Durum Güncelleme İşlemi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newStatus = $_POST['status'];
    $update = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    if ($update->execute([$newStatus, $id])) {
        header("Location: order-detail.php?id=$id&status=updated");
        exit;
    }
}

include 'includes/header.php'; 
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sipariş İçeriği (#<?php echo $id; ?>)</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ürün</th>
                            <th>Adet</th>
                            <th>Birim Fiyat</th>
                            <th>Toplam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo $item['product_name']; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['unit_price'], 2); ?> TL</td>
                            <td><?php echo number_format($item['quantity'] * $item['unit_price'], 2); ?> TL</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">Sipariş Yönetimi</div>
            <div class="card-body">
                <p><strong>Müşteri:</strong> <?php echo $order['customer_name']; ?></p>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Sipariş Durumu</label>
                        <select name="status" class="form-select">
                            <option value="Beklemede" <?php if($order['order_status'] == 'Beklemede') echo 'selected'; ?>>Beklemede</option>
                            <option value="Hazırlanıyor" <?php if($order['order_status'] == 'Hazırlanıyor') echo 'selected'; ?>>Hazırlanıyor</option>
                            <option value="Kargolandı" <?php if($order['order_status'] == 'Kargolandı') echo 'selected'; ?>>Kargolandı</option>
                            <option value="Tamamlandı" <?php if($order['order_status'] == 'Tamamlandı') echo 'selected'; ?>>Tamamlandı</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Güncelle</button>
                </form>
                <hr>
                <a href="orders.php" class="btn btn-link w-100">Listeye Dön</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>