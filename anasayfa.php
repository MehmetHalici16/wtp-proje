<?php
require_once 'config.php';
girisKontrol();

$kullanici_id = $_SESSION['kullanici_id'];

$toplam_etkinlik = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as toplam FROM etkinlikler WHERE kullanici_id = $kullanici_id"))['toplam'];

$yaklasan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as toplam FROM etkinlikler WHERE kullanici_id = $kullanici_id AND etkinlik_tarihi >= CURDATE()"))['toplam'];

$gecmis = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as toplam FROM etkinlikler WHERE kullanici_id = $kullanici_id AND etkinlik_tarihi < CURDATE()"))['toplam'];

$son_etkinlikler = mysqli_query($conn, "SELECT * FROM etkinlikler WHERE kullanici_id = $kullanici_id ORDER BY olusturma_tarihi DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Sayfa - Fotoğraf Kulübü</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="stil.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="anasayfa.php">📷 Fotoğraf Kulübü</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="anasayfa.php">Ana Sayfa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="etkinlik_ekle.php">Etkinlik Ekle</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="etkinlikler.php">Etkinliklerim</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-info">Hoşgeldin, <?php echo $_SESSION['kullanici_ad']; ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="cikis.php">Çıkış</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="alert alert-primary">
            <h4>👋 Hoşgeldin, <?php echo $_SESSION['kullanici_ad']; ?>!</h4>
            <p class="mb-0">Fotoğraf kulübü etkinlik yönetim paneline hoş geldiniz.</p>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center border-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Toplam Etkinlik</h5>
                        <h2><?php echo $toplam_etkinlik; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center border-success">
                    <div class="card-body">
                        <h5 class="card-title text-success">Yaklaşan</h5>
                        <h2><?php echo $yaklasan; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center border-secondary">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">Geçmiş</h5>
                        <h2><?php echo $gecmis; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">🕐 Son Eklenen Etkinlikler</h5>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($son_etkinlikler) > 0): ?>
                    <div class="list-group">
                        <?php while ($etkinlik = mysqli_fetch_assoc($son_etkinlikler)): ?>
                            <a href="etkinlik_detay.php?id=<?php echo $etkinlik['id']; ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($etkinlik['baslik']); ?></h6>
                                        <small class="text-muted">
                                            📍 <?php echo htmlspecialchars($etkinlik['konum'] ?: 'Konum belirtilmemiş'); ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted">
                                            📅 <?php echo date('d.m.Y', strtotime($etkinlik['etkinlik_tarihi'])); ?>
                                        </small>
                                        <?php if ($etkinlik['kategori']): ?>
                                            <br><span class="badge bg-info"><?php echo htmlspecialchars($etkinlik['kategori']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-center text-muted">Henüz etkinlik eklenmemiş. <a href="etkinlik_ekle.php">Hemen ekleyin!</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; 2025 Fotoğraf Kulübü Yönetim Sistemi</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
