<?php
require_once 'config/db.php';
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // E-posta kontrolü
    $checkEmail = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
    $checkEmail->execute([$email]);
    
    if ($checkEmail->rowCount() > 0) {
        $error = "Bu e-posta adresi zaten kayıtlı!";
    } else {
        // Şifreyi güvenli hale getiriyoruz (Password Hashing)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$full_name, $email, $hashed_password])) {
            $success = "Kaydınız başarıyla oluşturuldu! Şimdi giriş yapabilirsiniz.";
        } else {
            $error = "Bir hata oluştu, lütfen tekrar deneyin.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol | Efe Can Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; min-height: 100vh; font-family: 'Inter', sans-serif; }
        .register-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">EFE CAN STORE</h3>
            </div>
            <div class="card register-card">
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-4">Hesap Oluştur</h4>
                    
                    <?php if($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
                    <?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?> <a href="login.php">Giriş Yap</a></div> <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">AD SOYAD</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Efe Can Bor" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">E-POSTA</label>
                            <input type="email" name="email" class="form-control" placeholder="efe@test.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">ŞİFRE</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">KAYIT OL</button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="small text-muted">Zaten hesabınız var mı? <a href="login.php" class="text-decoration-none fw-bold">Giriş Yap</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>