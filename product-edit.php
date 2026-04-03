<?php 
require_once 'includes/auth.php';
require_once 'config/db.php';

if (!isset($_GET['id'])) { header("Location: products.php"); exit; }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) { header("Location: products.php"); exit; }

// Güncelleme İşlemi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['product_name'];
    $category = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $desc = $_POST['description'];
    $image = $product['image_url']; // Varsayılan eski resim

    // Yeni resim yüklendiyse
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        if (move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $imageName)) {
            $image = $imageName; // Yeni resim adını ata
        }
    }

    $sql = "UPDATE products SET product_name=?, category_id=?, price=?, stock_quantity=?, description=?, image_url=? WHERE id=?";
    if ($pdo->prepare($sql)->execute([$name, $category, $price, $stock, $desc, $image, $id])) {
        header("Location: products.php?update=success");
        exit;
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
include 'includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-warning">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Ürünü Düzenle: <?php echo htmlspecialchars($product['product_name']); ?></h4>
            </div>
            <div class="card-body">
                <form action="product-edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Ürün Adı</label>
                        <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo $cat['category_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fiyat (TL)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok Adedi</label>
                        <input type="number" name="stock_quantity" class="form-control" value="<?php echo $product['stock_quantity']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mevcut Görsel</label><br>
                        <?php if($product['image_url']): ?>
                            <img src="uploads/<?php echo $product['image_url']; ?>" width="100" class="mb-2 img-thumbnail">
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Değişiklikleri Kaydet</button>
                        <a href="products.php" class="btn btn-secondary">Vazgeç</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>