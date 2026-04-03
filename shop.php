<?php 
require_once 'config/db.php'; 
// Sadece stoğu olan ürünleri en yeniden en eskiye sıralayarak getiriyoruz
$products = $pdo->query("SELECT * FROM products WHERE stock_quantity > 0 ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mağaza | Efe Can Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; color: #334155; }
        /* Home.php ile uyumlu Navbar */
        .navbar { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(10px); box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        
        .product-card { 
            border: none; 
            border-radius: 24px; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            background: #fff;
            overflow: hidden;
        }
        .product-card:hover { 
            transform: translateY(-12px); 
            box-shadow: 0 25px 50px rgba(0,0,0,0.1); 
        }
        .img-wrapper { 
            height: 280px; 
            overflow: hidden; 
            position: relative;
        }
        .img-wrapper img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.5s;
        }
        .product-card:hover .img-wrapper img { transform: scale(1.1); }
        .price-text { font-size: 1.5rem; color: #0d6efd; font-weight: 800; }
        .btn-buy { 
            border-radius: 50px; 
            font-weight: 700; 
            padding: 12px; 
            background: #111;
            border: none;
            transition: 0.3s;
        }
        .btn-buy:hover { background: #333; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-800 fs-3 text-dark" href="home.php">
            <i class="bi bi-cpu-fill text-primary me-2"></i>EFE CAN <span class="text-primary">STORE</span>
        </a>
        <div class="ms-auto">
            <ul class="navbar-nav fw-semibold">
                <li class="nav-item"><a class="nav-link px-3" href="home.php">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link px-3 active" href="shop.php">Ürünler</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row mb-5 text-center">
        <div class="col-lg-6 mx-auto">
            <h2 class="display-5 fw-bold mb-3">Ürün Katalogu</h2>
            <p class="text-muted lead">Aradığınız tüm donanım ve yazılım çözümleri burada.</p>
        </div>
    </div>

    <div class="row g-4">
        <?php if(empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-box-seam display-1 text-muted"></i>
                <h4 class="mt-3 text-muted">Henüz ürün eklenmemiş.</h4>
            </div>
        <?php else: ?>
            <?php foreach($products as $p): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 product-card shadow-sm">
                    <div class="img-wrapper">
                        <?php if($p['image_url']): ?>
                            <img src="uploads/<?php echo $p['image_url']; ?>" alt="<?php echo htmlspecialchars($p['product_name']); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x300?text=Görsel+Yok" alt="Yok">
                        <?php endif; ?>
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-white text-dark shadow-sm rounded-pill px-3 py-2 fw-bold">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Stokta
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($p['product_name']); ?></h5>
                        <p class="price-text mb-3"><?php echo number_format($p['price'], 2); ?> TL</p>
                        <p class="text-muted small">
                            <?php echo mb_strimwidth(htmlspecialchars($p['description']), 0, 100, "..."); ?>
                        </p>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <div class="d-grid">
                            <a href="checkout.php?product_id=<?php echo $p['id']; ?>" class="btn btn-dark btn-buy text-white">
                                <i class="bi bi-bag-plus me-2"></i> HEMEN SATIN AL
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer class="py-5 bg-dark text-white text-center mt-5">
    <div class="container">
        <p class="mb-0 opacity-50">© 2026 Efe Can Store | Full-Stack Portfolyo Projesi</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>