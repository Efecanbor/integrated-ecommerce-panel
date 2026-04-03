<?php
session_start();
require_once 'config/db.php';

$error = "";

// Eğer zaten giriş yapmışsa direkt panele gönder
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Şifre kontrolü (Kriptolu şifreyi çözerek kontrol eder)
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['full_name'];
        header("Location: index.php");
        exit;
    } else {
        $error = "E-posta veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | Efe Can Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.3);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e1e1e1;
            transition: all 0.3s;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
            border-color: #764ba2;
        }
        .btn-login {
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: transform 0.2s;
        }
        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="login-card animate__animated animate__fadeIn">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">Hoş Geldiniz</h2>
            <p class="text-muted">Efe Can Store Yönetim Sistemi</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger border-0 rounded-4 mb-4 small">
                <i class="bi bi-exclamation-circle me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['auth']) && $_GET['auth'] == 'success'): ?>
            <div class="alert alert-success border-0 rounded-4 mb-4 small">
                <i class="bi bi-check-circle me-2"></i> Kayıt başarılı! Şimdi giriş yapabilirsiniz.
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">E-POSTA ADRESİ</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="ornek@test.com" required>
                </div>
            </div>
            
            <div class="mb-4">
                <div class="d-flex justify-content-between">
                    <label class="form-label small fw-bold text-secondary">ŞİFRE</label>
                    <a href="#" class="small text-decoration-none text-primary">Şifremi Unuttum?</a>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 text-white mb-4">
                GİRİŞ YAP <i class="bi bi-arrow-right ms-2"></i>
            </button>
            
            <div class="text-center">
                <p class="small text-muted mb-0">Hesabınız yok mu? <a href="register.php" class="fw-bold text-decoration-none">Hemen Kaydolun</a></p>
                <hr class="my-4 opacity-25">
                <a href="home.php" class="text-muted small text-decoration-none"><i class="bi bi-house me-1"></i> Ana Sayfaya Dön</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>