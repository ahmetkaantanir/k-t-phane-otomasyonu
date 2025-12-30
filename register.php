<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Zaten giriş yapmışsa yönlendir
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = trim($_POST['ad'] ?? '');
    $soyad = trim($_POST['soyad'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $sifre_tekrar = $_POST['sifre_tekrar'] ?? '';
    
    if (empty($ad) || empty($soyad) || empty($email) || empty($sifre)) {
        $error = 'Tüm zorunlu alanları doldurun.';
    } elseif ($sifre !== $sifre_tekrar) {
        $error = 'Şifreler eşleşmiyor.';
    } elseif (strlen($sifre) < 6) {
        $error = 'Şifre en az 6 karakter olmalıdır.';
    } else {
        $conn = getDBConnection();
        
        // E-posta kontrolü
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Bu e-posta adresi zaten kullanılıyor.';
        } else {
            $hashed_password = password_hash($sifre, PASSWORD_DEFAULT);
            $rol = 'user';
            
            $stmt = $conn->prepare("INSERT INTO users (ad, soyad, email, telefon, sifre, rol) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $ad, $soyad, $email, $telefon, $hashed_password, $rol);
            
            if ($stmt->execute()) {
                $user_id = $conn->insert_id;
                addLog($user_id, 'Kayıt', 'Yeni kullanıcı kaydı oluşturuldu');
                
                $success = 'Kayıt başarılı! Giriş sayfasına yönlendiriliyorsunuz...';
                header("refresh:2;url=login.php");
            } else {
                $error = 'Kayıt sırasında bir hata oluştu.';
            }
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Kütüphane Otomasyonu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header text-center py-4">
                        <h3 class="mb-0">
                            <i class="bi bi-person-plus"></i> Yeni Üye Kaydı
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo escape($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> <?php echo escape($success); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="ad" class="form-label">Ad <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ad" name="ad" 
                                           value="<?php echo escape($_POST['ad'] ?? ''); ?>" required>
                                    <div class="invalid-feedback">Lütfen adınızı girin.</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="soyad" class="form-label">Soyad <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="soyad" name="soyad" 
                                           value="<?php echo escape($_POST['soyad'] ?? ''); ?>" required>
                                    <div class="invalid-feedback">Lütfen soyadınızı girin.</div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> E-posta <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo escape($_POST['email'] ?? ''); ?>" required>
                                <div class="invalid-feedback">Lütfen geçerli bir e-posta adresi girin.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="telefon" class="form-label">
                                    <i class="bi bi-telephone"></i> Telefon
                                </label>
                                <input type="tel" class="form-control" id="telefon" name="telefon" 
                                       value="<?php echo escape($_POST['telefon'] ?? ''); ?>" 
                                       placeholder="05551234567">
                            </div>
                            
                            <div class="mb-3">
                                <label for="sifre" class="form-label">
                                    <i class="bi bi-lock"></i> Şifre <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" id="sifre" name="sifre" 
                                       minlength="6" required>
                                <div class="invalid-feedback">Şifre en az 6 karakter olmalıdır.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sifre_tekrar" class="form-label">
                                    <i class="bi bi-lock-fill"></i> Şifre Tekrar <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" id="sifre_tekrar" name="sifre_tekrar" 
                                       minlength="6" required>
                                <div class="invalid-feedback">Şifreler eşleşmiyor.</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-person-plus"></i> Kayıt Ol
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="mb-0">Zaten hesabınız var mı?</p>
                            <a href="login.php" class="btn btn-outline-primary mt-2">
                                <i class="bi bi-box-arrow-in-right"></i> Giriş Yap
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Şifre eşleşme kontrolü
        document.getElementById('sifre_tekrar').addEventListener('input', function() {
            const sifre = document.getElementById('sifre').value;
            const sifreTekrar = this.value;
            
            if (sifre !== sifreTekrar) {
                this.setCustomValidity('Şifreler eşleşmiyor.');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>

