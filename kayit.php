<?php
require_once 'config.php';

if (isset($_SESSION['kullanici_id'])) {
    header("Location: anasayfa.php");
    exit();
}

$hata = "";
$basari = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad_soyad = temizle($conn, $_POST['ad_soyad']);
    $email = temizle($conn, $_POST['email']);
    $sifre = $_POST['sifre'];
    $sifre_tekrar = $_POST['sifre_tekrar'];

    if (empty($ad_soyad) || empty($email) || empty($sifre)) {
        $hata = "Lütfen tüm alanları doldurunuz!";
    } elseif ($sifre !== $sifre_tekrar) {
        $hata = "Şifreler eşleşmiyor!";
    } elseif (strlen($sifre) < 6) {
        $hata = "Şifre en az 6 karakter olmalıdır!";
    } else {
        $sorgu = mysqli_query($conn, "SELECT id FROM kullanicilar WHERE email = '$email'");
        if (mysqli_num_rows($sorgu) > 0) {
            $hata = "Bu email adresi zaten kayıtlı!";
        } else {
            $hash_sifre = password_hash($sifre, PASSWORD_DEFAULT);

            $ekle = mysqli_query($conn, "INSERT INTO kullanicilar (ad_soyad, email, sifre) VALUES ('$ad_soyad', '$email', '$hash_sifre')");

            if ($ekle) {
                $basari = "Kayıt başarılı! Şimdi giriş yapabilirsiniz.";
            } else {
                $hata = "Kayıt sırasında bir hata oluştu!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Fotoğraf Kulübü</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="stil.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">📷 Fotoğraf Kulübü</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="giris.php">Giriş Yap</a>
                <a class="nav-link active" href="kayit.php">Kayıt Ol</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">📝 Kayıt Ol</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($hata): ?>
                            <div class="alert alert-danger"><?php echo $hata; ?></div>
                        <?php endif; ?>
                        <?php if ($basari): ?>
                            <div class="alert alert-success"><?php echo $basari; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="ad_soyad" class="form-label">Ad Soyad</label>
                                <input type="text" class="form-control" id="ad_soyad" name="ad_soyad" required
                                    value="<?php echo isset($ad_soyad) ? $ad_soyad : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Adresi</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                    value="<?php echo isset($email) ? $email : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="sifre" class="form-label">Şifre</label>
                                <input type="password" class="form-control" id="sifre" name="sifre" required>
                                <small class="text-muted">En az 6 karakter olmalıdır.</small>
                            </div>
                            <div class="mb-3">
                                <label for="sifre_tekrar" class="form-label">Şifre Tekrar</label>
                                <input type="password" class="form-control" id="sifre_tekrar" name="sifre_tekrar" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kayıt Ol</button>
                        </form>

                        <hr>
                        <p class="text-center">Zaten hesabınız var mı? <a href="giris.php">Giriş Yap</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
