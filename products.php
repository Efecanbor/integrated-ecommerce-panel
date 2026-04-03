<?php 
require_once 'includes/auth.php'; // Güvenlik kontrolü
require_once 'config/db.php';
include 'includes/header.php'; 

// Ürünleri kategorileriyle birlikte çekiyoruz
$query = "SELECT p.*, c.category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.created_at DESC";
$products = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Ürün Yönetimi</h1>
    <a href="product-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Yeni Ürün Ekle
    </a>
</div>

<?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div class="alert alert-success">İşlem başarıyla tamamlandı!</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ürün Adı</th>
                <th>Kategori</th>
                <th>Fiyat</th>
                <th>Stok</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td>#<?php echo $product['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($product['product_name']); ?></strong></td>
                <td><span class="badge bg-info text-dark"><?php echo $product['category_name'] ?? 'Genel'; ?></span></td>
                <td><?php echo number_format($product['price'], 2); ?> TL</td>
                <td>
                    <?php if($product['stock_quantity'] < 10): ?>
                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> <?php echo $product['stock_quantity']; ?></span>
                    <?php else: ?>
                        <?php echo $product['stock_quantity']; ?>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="product-edit.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="product-delete.php?id=<?php echo $product['id']; ?>" 
                           class="btn btn-outline-danger" 
                           onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')"><i class="bi bi-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>