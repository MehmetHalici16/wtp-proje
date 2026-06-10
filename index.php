<?php
require_once 'config.php';

if (isset($_SESSION['kullanici_id'])) {
    header("Location: anasayfa.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotoğraf Kulübü Yönetim Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="stil.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">📷 Fotoğraf Kulübü</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="giris.php">Giriş Yap</a>
                <a class="nav-link" href="kayit.php">Kayıt Ol</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="text-center">
            <h1 class="mb-3">📷 Fotoğraf Kulübü Yönetim Sistemi</h1>
            <p class="lead text-muted">Fotoğraf etkinliklerinizi kolayca planlayın ve yönetin.</p>
            <hr>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">📅 Etkinlik Planlama</h5>
                        <p class="card-text">Fotoğraf gezileri, workshop'lar ve diğer etkinliklerinizi kolayca planlayın.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">🗂️ Kategori Yönetimi</h5>
                        <p class="card-text">Doğa, portre, sokak gibi farklı kategorilerde etkinlikler oluşturun.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">📊 Takip</h5>
                        <p class="card-text">Etkinliklerinizi listeleyin, düzenleyin ve geçmişinizi takip edin.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="kayit.php" class="btn btn-primary btn-lg me-2">Kayıt Ol</a>
            <a href="giris.php" class="btn btn-outline-primary btn-lg">Giriş Yap</a>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; 2025 Fotoğraf Kulübü Yönetim Sistemi | Web Tabanlı Programlama Projesi</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
