<?php 
require_once 'includes/auth.php'; // Güvenlik Kontrolü
require_once 'config/db.php';
include 'includes/header.php'; 

// Siparişleri en yeni en üstte olacak şekilde çekiyoruz
$query = "SELECT * FROM orders ORDER BY order_date DESC";
$orders = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sipariş Yönetimi</h1>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Sipariş ID</th>
                <th>Müşteri Adı</th>
                <th>Toplam Tutar</th>
                <th>Tarih</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?><br>
                    <small class="text-muted"><?php echo $order['customer_email']; ?></small>
                </td>
                <td><strong><?php echo number_format($order['total_amount'], 2); ?> TL</strong></td>
                <td><?php echo date('d.m.Y H:i', strtotime($order['order_date'])); ?></td>
                <td>
                    <?php 
                    $badgeClass = 'bg-secondary';
                    if($order['order_status'] == 'Beklemede') $badgeClass = 'bg-warning text-dark';
                    if($order['order_status'] == 'Hazırlanıyor') $badgeClass = 'bg-info';
                    if($order['order_status'] == 'Kargolandı') $badgeClass = 'bg-primary';
                    if($order['order_status'] == 'Tamamlandı') $badgeClass = 'bg-success';
                    ?>
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $order['order_status']; ?></span>
                </td>
                <td>
                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-eye"></i> Detay
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>