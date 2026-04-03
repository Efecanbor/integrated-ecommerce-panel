<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Efe Can Store | Teknoloji ve Yazılım Çözümleri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; scroll-behavior: smooth; color: #334155; }
        .navbar { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(10px); box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.6)), 
                        url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 85vh;
            display: flex;
            align-items: center;
            color: white;
        }
        
        .cta-btn {
            padding: 15px 40px;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.3s;
        }

        /* Özellik Kartları */
        .feature-card {
            padding: 40px;
            border-radius: 24px;
            background: #fff;
            border: 1px solid #f1f5f9;
            transition: 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        .map-container {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: 450px;
        }

        footer { background: #0f172a; color: #94a3b8; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-800 fs-3 text-dark" href="home.php">
            <i class="bi bi-cpu-fill text-primary me-2"></i>EFE CAN <span class="text-primary">STORE</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto fw-semibold">
                <li class="nav-item"><a class="nav-link px-3" href="#about">Hakkımızda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="shop.php">Mağaza</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#contact">İletişim</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="shop.php" class="btn btn-primary rounded-pill px-4 shadow-sm">Alışverişe Başla</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <h1 class="display-2 fw-800 mb-4">Geleceğin Teknolojisi <br><span class="text-primary">Buca'da.</span></h1>
                <p class="lead fs-4 mb-5 opacity-75">Güvenli alışveriş altyapımız ve uzman kadromuzla, ihtiyacınız olan tüm bilişim çözümleri tek bir noktada.</p>
                <div class="d-flex gap-3">
                    <a href="shop.php" class="btn btn-primary btn-lg cta-btn shadow">Ürünleri İncele</a>
                    <a href="#about" class="btn btn-outline-light btn-lg cta-btn">Daha Fazla Bilgi</a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="py-5 bg-white">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="display-4 text-primary mb-3"><i class="bi bi-shield-check"></i></div>
                    <h4 class="fw-bold">Güvenli Ödeme</h4>
                    <p class="text-muted">SSL sertifikalı ve şifreli altyapımızla verileriniz her zaman güvende.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="display-4 text-primary mb-3"><i class="bi bi-truck"></i></div>
                    <h4 class="fw-bold">Hızlı Teslimat</h4>
                    <p class="text-muted">Buca ve çevresine aynı gün, tüm Türkiye'ye 24 saatte kargo imkanı.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="display-4 text-primary mb-3"><i class="bi bi-chat-left-dots"></i></div>
                    <h4 class="fw-bold">7/24 Destek</h4>
                    <p class="text-muted">Satın alma öncesi ve sonrası uzman ekibimizle her zaman yanınızdayız.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-5 bg-light border-top border-bottom">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg mb-4 mb-lg-0">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h6 class="text-primary fw-bold text-uppercase">Vizyonumuz</h6>
                <h2 class="display-5 fw-bold mb-4">Mühendislik ve Ticaretin Buluşma Noktası</h2>
                <p class="lead mb-4">Efe Can Store, İzmir Buca Tınaztepe bölgesinde temelleri atılmış, yazılım odaklı bir e-ticaret platformudur.</p>
                <p class="text-muted mb-4">Amacımız, en karmaşık teknolojileri en basit ve kullanıcı dostu arayüzlerle son kullanıcıya ulaştırmaktır. Geliştirdiğimiz özel yönetim paneli ile stok ve sipariş yönetimini hatasız gerçekleştiriyoruz.</p>
                <div class="d-flex gap-4">
                    <div class="text-center">
                        <h2 class="fw-bold text-primary mb-0">500+</h2>
                        <small class="text-muted">Mutlu Müşteri</small>
                    </div>
                    <div class="text-center">
                        <h2 class="fw-bold text-primary mb-0">1000+</h2>
                        <small class="text-muted">Tamamlanan Satış</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-5 bg-white">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="fw-bold mb-4">Bize Ulaşın</h2>
                <p class="text-muted mb-5">Sorularınız, iş birlikleriniz veya destek talepleriniz için formumuzu kullanabilir veya ofisimize uğrayabilirsiniz.</p>
                
                <div class="mb-4 d-flex align-items-center">
                    <div class="fs-3 text-primary me-3"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <h6 class="fw-bold mb-0">Adres</h6>
                        <p class="text-muted mb-0">Buca Tınaztepe, İzmir</p>
                    </div>
                </div>
                
                <div class="mb-4 d-flex align-items-center">
                    <div class="fs-3 text-primary me-3"><i class="bi bi-envelope"></i></div>
                    <div>
                        <h6 class="fw-bold mb-0">E-posta</h6>
                        <p class="text-muted mb-0">info@efecanstore.com</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12513.791556396414!2d27.17042595!3d38.37564755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14bbdf6422d10667%3A0xc3f83737ec38c471!2sBuca%20T%C4%B1naztepe%2C%20Buca%2F%C4%B0zmir!5e0!3m2!1str!2str!4v1700000000000" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-5 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                <h4 class="fw-bold text-white mb-0">EFE CAN STORE</h4>
                <p class="small mb-0 opacity-50">Bir Bilgisayar Programcılığı Portfolyo Projesi</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="fs-4 d-flex justify-content-center justify-content-md-end gap-3">
                    <a href="#" class="text-white opacity-75"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white opacity-75"><i class="bi bi-github"></i></a>
                    <a href="#" class="text-white opacity-75"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
        <hr class="my-4 opacity-10">
        <div class="text-center small opacity-50">
            © 2026 Efe Can Bor | Tüm Hakları Saklıdır.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>