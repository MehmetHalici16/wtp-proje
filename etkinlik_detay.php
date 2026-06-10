<?php
require_once 'config.php';
girisKontrol();

$kullanici_id = $_SESSION['kullanici_id'];

if (!isset($_GET['id'])) {
    header("Location: etkinlikler.php");
    exit();
}

$etkinlik_id = intval($_GET['id']);

$sorgu = mysqli_query($conn, "SELECT * FROM etkinlikler WHERE id = $etkinlik_id AND kullanici_id = $kullanici_id");

if (mysqli_num_rows($sorgu) == 0) {
    header("Location: etkinlikler.php");
    exit();
}

$etkinlik = mysqli_fetch_assoc($sorgu);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etkinlik Detayı - Fotoğraf Kulübü</title>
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
                        <a class="nav-link" href="anasayfa.php">Ana Sayfa</a>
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">📌 Etkinlik Detayı</h4>
                    </div>
                    <div class="card-body">
                        <h3><?php echo htmlspecialchars($etkinlik['baslik']); ?></h3>
                        <hr>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>📅 Tarih:</strong>
                                <p><?php echo date('d.m.Y', strtotime($etkinlik['etkinlik_tarihi'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <strong>🏷️ Kategori:</strong>
                                <p>
                                    <?php if ($etkinlik['kategori']): ?>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($etkinlik['kategori']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Belirtilmemiş</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>📍 Konum:</strong>
                            <p><?php echo htmlspecialchars($etkinlik['konum'] ?: 'Belirtilmemiş'); ?></p>
                        </div>

                        <div class="mb-3">
                            <strong>📝 Açıklama:</strong>
                            <p><?php echo nl2br(htmlspecialchars($etkinlik['aciklama'] ?: 'Açıklama eklenmemiş.')); ?></p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">
                                Oluşturulma: <?php echo date('d.m.Y H:i', strtotime($etkinlik['olusturma_tarihi'])); ?>
                            </small>
                        </div>

                        <hr>
                        <a href="etkinlik_duzenle.php?id=<?php echo $etkinlik['id']; ?>" class="btn btn-warning">✏️ Düzenle</a>
                        <a href="etkinlikler.php?sil=<?php echo $etkinlik['id']; ?>" class="btn btn-danger"
                            onclick="return confirm('Bu etkinliği silmek istediğinizden emin misiniz?')">🗑️ Sil</a>
                        <a href="etkinlikler.php" class="btn btn-secondary">← Geri Dön</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
