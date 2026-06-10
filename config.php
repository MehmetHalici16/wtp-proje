<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "fotograf_kulubu";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Veritabanı bağlantısı başarısız: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

session_start();

function temizle($conn, $veri) {
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($veri)));
}

function girisKontrol() {
    if (!isset($_SESSION['kullanici_id'])) {
        header("Location: giris.php");
        exit();
    }
}
?>
