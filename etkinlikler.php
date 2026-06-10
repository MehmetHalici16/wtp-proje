<?php
require_once 'config.php';
girisKontrol();

$kullanici_id = $_SESSION['kullanici_id'];
$sorgu = mysqli_query($conn, "SELECT * FROM etkinlikler WHERE kullanici_id = '$kullanici_id' ORDER BY etkinlik_tarihi DESC");

if (isset($_GET['sil'])) {
    $sil_id = intval($_GET['sil']);
    $kontrol = mysqli_query($conn, "SELECT id FROM etkinlikler WHERE id = $sil_id AND kullanici_id = $kullanici_id");

    if (mysqli_num_rows($kontrol) > 0) {
        mysqli_query($conn, "DELETE FROM etkinlikler WHERE id = $sil_id AND kullanici_id = $kullanici_id");
        header("Location: etkinlikler.php?silindi=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etkinliklerim - Fotoğraf Kulübü</title>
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
                        <a class="nav-link active" href="etkinlikler.php">Etkinliklerim</a>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>📋 Etkinliklerim</h2>
            <a href="etkinlik_ekle.php" class="btn btn-primary">+ Yeni Etkinlik</a>
        </div>

        <?php if (isset($_GET['silindi'])): ?>
            <div class="alert alert-warning">Etkinlik başarıyla silindi.</div>
        <?php endif; ?>

        <?php if (isset($_GET['guncellendi'])): ?>
            <div class="alert alert-success">Etkinlik başarıyla güncellendi.</div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($sorgu) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Başlık</th>
                            <th>Kategori</th>
                            <th>Tarih</th>
                            <th>Konum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sayac = 1; ?>
                        <?php while ($etkinlik = mysqli_fetch_assoc($sorgu)): ?>
                            <tr>
                                <td><?php echo $sayac++; ?></td>
                                <td><strong><?php echo htmlspecialchars($etkinlik['baslik']); ?></strong></td>
                                <td>
                                    <?php if ($etkinlik['kategori']): ?>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($etkinlik['kategori']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d.m.Y', strtotime($etkinlik['etkinlik_tarihi'])); ?></td>
                                <td><?php echo htmlspecialchars($etkinlik['konum'] ?: '-'); ?></td>
                                <td>
                                    <a href="etkinlik_detay.php?id=<?php echo $etkinlik['id']; ?>" class="btn btn-sm btn-info">Detay</a>
                                    <a href="etkinlik_duzenle.php?id=<?php echo $etkinlik['id']; ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="etkinlikler.php?sil=<?php echo $etkinlik['id']; ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Bu etkinliği silmek istediğinizden emin misiniz?')">Sil</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Henüz etkinlik eklemediniz. 
                <a href="etkinlik_ekle.php">İlk etkinliğinizi ekleyin!</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
