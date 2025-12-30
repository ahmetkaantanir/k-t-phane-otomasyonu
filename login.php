<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Zaten giriş yapmışsa yönlendir
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    
    if (empty($email) || empty($sifre)) {
        $error = 'E-posta ve şifre alanları boş bırakılamaz.';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($sifre, $user['sifre'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['ad'] = $user['ad'];
                $_SESSION['soyad'] = $user['soyad'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['rol'] = $user['rol'];
                
                addLog($user['id'], 'Giriş', 'Kullanıcı sisteme giriş yaptı');
                
                header('Location: index.php');
                exit;
            } else {
                $error = 'E-posta veya şifre hatalı.';
            }
        } else {
            $error = 'E-posta veya şifre hatalı.';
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
    <title>Giriş Yap - Kütüphane Otomasyonu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header text-center py-4">
                        <h3 class="mb-0">
                            <i class="bi bi-book"></i> Kütüphane Otomasyonu
                        </h3>
                        <p class="mb-0 mt-2">Giriş Yap</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo escape($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> E-posta
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo escape($_POST['email'] ?? ''); ?>" required>
                                <div class="invalid-feedback">
                                    Lütfen geçerli bir e-posta adresi girin.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sifre" class="form-label">
                                    <i class="bi bi-lock"></i> Şifre
                                </label>
                                <input type="password" class="form-control" id="sifre" name="sifre" required>
                                <div class="invalid-feedback">
                                    Lütfen şifrenizi girin.
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right"></i> Giriş Yap
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="mb-0">Hesabınız yok mu?</p>
                            <a href="register.php" class="btn btn-outline-primary mt-2">
                                <i class="bi bi-person-plus"></i> Kayıt Ol
                            </a>
                        </div>
                        
                        <div class="mt-4 p-3 bg-light rounded">
                            <small class="text-muted">
                                <strong>Test Kullanıcıları:</strong><br>
                                Admin: admin@kutuphane.com / admin123<br>
                                (Yeni kullanıcılar kayıt olabilir)
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>

