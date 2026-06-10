<?php
require_once 'config.php';
girisKontrol();

$kullanici_id = $_SESSION['kullanici_id'];
$hata = "";
$basari = "";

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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $baslik = temizle($conn, $_POST['baslik']);
    $aciklama = temizle($conn, $_POST['aciklama']);
    $etkinlik_tarihi = temizle($conn, $_POST['etkinlik_tarihi']);
    $konum = temizle($conn, $_POST['konum']);
    $kategori = temizle($conn, $_POST['kategori']);

    if (empty($baslik) || empty($etkinlik_tarihi)) {
        $hata = "Başlık ve tarih alanları zorunludur!";
    } else {
        $guncelle = "UPDATE etkinlikler SET 
                      baslik = '$baslik', 
                      aciklama = '$aciklama', 
                      etkinlik_tarihi = '$etkinlik_tarihi', 
                      konum = '$konum', 
                      kategori = '$kategori' 
                      WHERE id = $etkinlik_id AND kullanici_id = $kullanici_id";

        if (mysqli_query($conn, $guncelle)) {
            header("Location: etkinlikler.php?guncellendi=1");
            exit();
        } else {
            $hata = "Güncelleme sırasında hata oluştu!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etkinlik Düzenle - Fotoğraf Kulübü</title>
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
                    <div class="card-header bg-warning">
                        <h4 class="mb-0">✏️ Etkinlik Düzenle</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($hata): ?>
                            <div class="alert alert-danger"><?php echo $hata; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="baslik" class="form-label">Etkinlik Başlığı *</label>
                                <input type="text" class="form-control" id="baslik" name="baslik" required
                                    value="<?php echo htmlspecialchars($etkinlik['baslik']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="aciklama" class="form-label">Açıklama</label>
                                <textarea class="form-control" id="aciklama" name="aciklama" rows="4"><?php echo htmlspecialchars($etkinlik['aciklama']); ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="etkinlik_tarihi" class="form-label">Etkinlik Tarihi *</label>
                                    <input type="date" class="form-control" id="etkinlik_tarihi" name="etkinlik_tarihi" required
                                        value="<?php echo $etkinlik['etkinlik_tarihi']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <select class="form-select" id="kategori" name="kategori">
                                        <option value="">Seçiniz...</option>
                                        <option value="Doğa" <?php echo $etkinlik['kategori'] == 'Doğa' ? 'selected' : ''; ?>>Doğa Fotoğrafçılığı</option>
                                        <option value="Portre" <?php echo $etkinlik['kategori'] == 'Portre' ? 'selected' : ''; ?>>Portre Fotoğrafçılığı</option>
                                        <option value="Sokak" <?php echo $etkinlik['kategori'] == 'Sokak' ? 'selected' : ''; ?>>Sokak Fotoğrafçılığı</option>
                                        <option value="Makro" <?php echo $etkinlik['kategori'] == 'Makro' ? 'selected' : ''; ?>>Makro Fotoğrafçılık</option>
                                        <option value="Gece" <?php echo $etkinlik['kategori'] == 'Gece' ? 'selected' : ''; ?>>Gece Fotoğrafçılığı</option>
                                        <option value="Mimari" <?php echo $etkinlik['kategori'] == 'Mimari' ? 'selected' : ''; ?>>Mimari Fotoğrafçılık</option>
                                        <option value="Workshop" <?php echo $etkinlik['kategori'] == 'Workshop' ? 'selected' : ''; ?>>Workshop / Eğitim</option>
                                        <option value="Diger" <?php echo $etkinlik['kategori'] == 'Diger' ? 'selected' : ''; ?>>Diğer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="konum" class="form-label">Konum</label>
                                <input type="text" class="form-control" id="konum" name="konum"
                                    value="<?php echo htmlspecialchars($etkinlik['konum']); ?>">
                            </div>
                            <button type="submit" class="btn btn-warning">Güncelle</button>
                            <a href="etkinlikler.php" class="btn btn-secondary">İptal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
