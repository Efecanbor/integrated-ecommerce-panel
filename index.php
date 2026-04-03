<?php 
require_once 'includes/auth.php';
require_once 'config/db.php';
include 'includes/header.php'; 

// İstatistikler
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status = 'Tamamlandı'")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Beklemede'")->fetchColumn();

// Grafik İçin Veri Hazırlama (Son 7 Günlük Satış)
$chartData = $pdo->query("SELECT DATE(order_date) as date, SUM(total_amount) as daily_total 
                          FROM orders 
                          GROUP BY DATE(order_date) 
                          ORDER BY date DESC LIMIT 7")->fetchAll();
$dates = []; $totals = [];
foreach(array_reverse($chartData) as $data) {
    $dates[] = date('d M', strtotime($data['date']));
    $totals[] = $data['daily_total'];
}
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Yönetim Paneli</h1>
    <a href="export-orders.php" class="btn btn-outline-success btn-sm"><i class="bi bi-download"></i> Rapor İndir</a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Satış Performansı (Son 7 Gün)</strong></div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-dark text-white mb-3">
            <div class="card-body">
                <h6>Toplam Kazanç</h6>
                <h3><?php echo number_format($totalRevenue ?? 0, 2); ?> TL</h3>
            </div>
        </div>
        <div class="card shadow-sm border-0 bg-warning text-dark">
            <div class="card-body">
                <h6>Bekleyen Siparişler</h6>
                <h3><?php echo $pendingOrders; ?> Adet</h3>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Günlük Satış (TL)',
            data: <?php echo json_encode($totals); ?>,
            borderColor: '#0d6efd',
            tension: 0.3,
            fill: true,
            backgroundColor: 'rgba(13, 110, 253, 0.1)'
        }]
    }
});
</script>

<?php include 'includes/footer.php'; ?>