# AI Sohbet Geçmişi

## Ben:
Fotoğraf kulübü yönetim sistemi yapacağım. PHP ve MySQL kullanarak kullanıcı kaydı, giriş/çıkış, etkinlik ekleme, listeleme, düzenleme ve silme özellikleri olsun. Bootstrap ile tasarlayacağım. Veritabanı yapısı nasıl olmalı?

## AI:
Fotoğraf kulübü yönetim sistemi için iki tablo oluşturmanız yeterli olacaktır:

1. **kullanicilar** tablosu: Kullanıcı bilgilerini ve hash'lenmiş şifreleri saklamak için.
2. **etkinlikler** tablosu: Kullanıcıların oluşturduğu etkinlikleri saklamak için.

```sql
CREATE TABLE kullanicilar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    sifre VARCHAR(255) NOT NULL,
    kayit_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE etkinlikler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_id INT NOT NULL,
    baslik VARCHAR(200) NOT NULL,
    aciklama TEXT,
    etkinlik_tarihi DATE NOT NULL,
    konum VARCHAR(200),
    kategori VARCHAR(100),
    olusturma_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id)
);
```

Şifreleri `password_hash()` fonksiyonu ile hash'leyerek kaydedin. Giriş kontrolü için `password_verify()` kullanın.

## Ben:
Kullanıcı oturum yönetimini nasıl yapmalıyım? Cookie mi session mu?

## AI:
PHP'de oturum yönetimi için `$_SESSION` kullanmanız daha güvenlidir. Session kullanımı şu şekilde:

```php
session_start();

// Giriş yapıldığında
$_SESSION['kullanici_id'] = $kullanici['id'];
$_SESSION['kullanici_ad'] = $kullanici['ad_soyad'];

// Kontrol için
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: giris.php");
    exit();
}

// Çıkış için
session_unset();
session_destroy();
```

Session kullanmak cookie'ye göre daha güvenlidir çünkü veriler sunucuda saklanır.

## Ben:
Password hash nasıl yapılır?

## AI:
PHP'nin yerleşik `password_hash()` ve `password_verify()` fonksiyonlarını kullanabilirsiniz:

```php
// Kayıt sırasında şifreyi hash'le
$hash_sifre = password_hash($sifre, PASSWORD_DEFAULT);

// Giriş sırasında şifreyi doğrula
if (password_verify($girilen_sifre, $veritabanindaki_hash)) {
    // Şifre doğru
}
```

`PASSWORD_DEFAULT` bcrypt algoritmasını kullanır ve otomatik olarak salt ekler.

## Ben:
Bootstrap ile basit bir form nasıl yapılır?

## AI:
Bootstrap 5 ile form oluşturmak için:

```html
<form method="POST">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <div class="mb-3">
        <label for="sifre" class="form-label">Şifre</label>
        <input type="password" class="form-control" id="sifre" name="sifre">
    </div>
    <button type="submit" class="btn btn-primary">Giriş</button>
</form>
```

Bootstrap CDN linkini `<head>` bölümüne eklemeyi unutmayın:
```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
```
