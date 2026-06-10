<?php
require_once 'config.php';

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: giris.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Etkinlik Ekle - Fotoğraf Kulübü</title>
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
                        <a class="nav-link active" href="etkinlik_ekle.php">Etkinlik Ekle</a>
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
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">📅 Yeni Etkinlik Ekle</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $hata = "";
                        $basari = "";

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $baslik = temizle($conn, $_POST['baslik']);
                            $aciklama = temizle($conn, $_POST['aciklama']);
                            $etkinlik_tarihi = temizle($conn, $_POST['etkinlik_tarihi']);
                            $konum = temizle($conn, $_POST['konum']);
                            $kategori = temizle($conn, $_POST['kategori']);
                            $kullanici_id = $_SESSION['kullanici_id'];

                            if (empty($baslik) || empty($etkinlik_tarihi)) {
                                $hata = "Başlık ve tarih alanları zorunludur!";
                            } else {
                                $sorgu = "INSERT INTO etkinlikler (kullanici_id, baslik, aciklama, etkinlik_tarihi, konum, kategori) 
                                          VALUES ('$kullanici_id', '$baslik', '$aciklama', '$etkinlik_tarihi', '$konum', '$kategori')";

                                if (mysqli_query($conn, $sorgu)) {
                                    $basari = "Etkinlik başarıyla eklendi!";
                                } else {
                                    $hata = "Etkinlik eklenirken bir hata oluştu: " . mysqli_error($conn);
                                }
                            }
                        }
                        ?>

                        <?php if ($hata): ?>
                            <div class="alert alert-danger"><?php echo $hata; ?></div>
                        <?php endif; ?>
                        <?php if ($basari): ?>
                            <div class="alert alert-success"><?php echo $basari; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="baslik" class="form-label">Etkinlik Başlığı *</label>
                                <input type="text" class="form-control" id="baslik" name="baslik" required
                                    placeholder="Örn: Gün Batımı Fotoğraf Gezisi">
                            </div>
                            <div class="mb-3">
                                <label for="aciklama" class="form-label">Açıklama</label>
                                <textarea class="form-control" id="aciklama" name="aciklama" rows="4"
                                    placeholder="Etkinlik hakkında detaylı bilgi yazınız..."></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="etkinlik_tarihi" class="form-label">Etkinlik Tarihi *</label>
                                    <input type="date" class="form-control" id="etkinlik_tarihi" name="etkinlik_tarihi" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <select class="form-select" id="kategori" name="kategori">
                                        <option value="">Seçiniz...</option>
                                        <option value="Doğa">Doğa Fotoğrafçılığı</option>
                                        <option value="Portre">Portre Fotoğrafçılığı</option>
                                        <option value="Sokak">Sokak Fotoğrafçılığı</option>
                                        <option value="Makro">Makro Fotoğrafçılık</option>
                                        <option value="Gece">Gece Fotoğrafçılığı</option>
                                        <option value="Mimari">Mimari Fotoğrafçılık</option>
                                        <option value="Workshop">Workshop / Eğitim</option>
                                        <option value="Diger">Diğer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="konum" class="form-label">Konum</label>
                                <input type="text" class="form-control" id="konum" name="konum"
                                    placeholder="Örn: Belgrad Ormanı, İstanbul">
                            </div>
                            <button type="submit" class="btn btn-primary">Etkinlik Ekle</button>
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
