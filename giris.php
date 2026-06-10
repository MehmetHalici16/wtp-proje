<?php
require_once 'config.php';

if (isset($_SESSION['kullanici_id'])) {
    header("Location: anasayfa.php");
    exit();
}

$hata = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = temizle($conn, $_POST['email']);
    $sifre = $_POST['sifre'];

    if (empty($email) || empty($sifre)) {
        $hata = "Lütfen tüm alanları doldurunuz!";
    } else {
        $sorgu = mysqli_query($conn, "SELECT * FROM kullanicilar WHERE email = '$email'");

        if (mysqli_num_rows($sorgu) == 1) {
            $kullanici = mysqli_fetch_assoc($sorgu);

            if (password_verify($sifre, $kullanici['sifre'])) {
                $_SESSION['kullanici_id'] = $kullanici['id'];
                $_SESSION['kullanici_ad'] = $kullanici['ad_soyad'];
                $_SESSION['kullanici_email'] = $kullanici['email'];

                header("Location: anasayfa.php");
                exit();
            } else {
                $hata = "Email veya şifre hatalı!";
            }
        } else {
            $hata = "Email veya şifre hatalı!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Fotoğraf Kulübü</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="stil.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">📷 Fotoğraf Kulübü</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="giris.php">Giriş Yap</a>
                <a class="nav-link" href="kayit.php">Kayıt Ol</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">🔐 Giriş Yap</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($hata): ?>
                            <div class="alert alert-danger"><?php echo $hata; ?></div>
                        <?php endif; ?>

                        <?php if (isset($_GET['kayit']) && $_GET['kayit'] == 'basarili'): ?>
                            <div class="alert alert-success">Kayıt başarılı! Giriş yapabilirsiniz.</div>
                        <?php endif; ?>

                        <?php if (isset($_GET['cikis'])): ?>
                            <div class="alert alert-info">Başarıyla çıkış yaptınız.</div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Adresi</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                    value="<?php echo isset($email) ? $email : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="sifre" class="form-label">Şifre</label>
                                <input type="password" class="form-control" id="sifre" name="sifre" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Giriş Yap</button>
                        </form>

                        <hr>
                        <p class="text-center">Hesabınız yok mu? <a href="kayit.php">Kayıt Ol</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
