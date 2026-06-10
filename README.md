# 📷 Fotoğraf Kulübü Yönetim Sistemi

Bu proje, **Web Tabanlı Programlama** dersi kapsamında geliştirilen bir fotoğraf kulübü etkinlik yönetim sistemidir.

## 🛠️ Kullanılan Teknolojiler

- **PHP** (Backend)
- **MySQL** (Veritabanı)
- **Bootstrap 5** (CSS Framework)
- **HTML5**

## 📋 Özellikler

- Kullanıcı kayıt ve giriş sistemi (şifreler hash'lenerek saklanır)
- Oturum yönetimi (PHP Sessions)
- Etkinlik ekleme (Create)
- Etkinlikleri listeleme (Read)
- Etkinlik düzenleme (Update)
- Etkinlik silme (Delete)
- Etkinlik detay görüntüleme
- Kategori bazlı etkinlik yönetimi
- Dashboard ile istatistik görüntüleme

## 📂 Dosya Yapısı

```
├── config.php              # Veritabanı bağlantısı ve ayarlar
├── veritabani.sql          # Veritabanı oluşturma scripti
├── index.php               # Ana sayfa (giriş yapılmamış)
├── kayit.php               # Kullanıcı kayıt sayfası
├── giris.php               # Giriş sayfası
├── cikis.php               # Çıkış işlemi
├── anasayfa.php            # Dashboard (giriş yapılmış)
├── etkinlik_ekle.php       # Yeni etkinlik ekleme
├── etkinlikler.php         # Etkinlik listesi
├── etkinlik_duzenle.php    # Etkinlik düzenleme
├── etkinlik_detay.php      # Etkinlik detayı
├── stil.css                # Özel CSS dosyası
└── README.md               # Bu dosya
```

## 🚀 Kurulum

1. XAMPP veya benzeri bir yerel sunucu kurun
2. `veritabani.sql` dosyasını phpMyAdmin üzerinden çalıştırın
3. `config.php` dosyasındaki veritabanı bilgilerini kendi ayarlarınıza göre düzenleyin
4. Proje dosyalarını `htdocs` klasörüne kopyalayın
5. Tarayıcıdan `http://localhost/proje2/` adresine gidin

## 📸 Ekran Görüntüleri

Uygulamanın arayüzüne ait ekran görüntüleri (büyütmek için resimlerin üzerine tıklayabilirsiniz):

[![Ekran Görüntüsü 1](ekran1.png)](ekran1.png)

[![Ekran Görüntüsü 2](ekran2.png)](ekran2.png)

[![Ekran Görüntüsü 3](ekran3.png)](ekran3.png)

## 🎥 Tanıtım Videosu

https://www.youtube.com/watch?v=kFVfyvRxXH4

## 👤 Geliştirici

Web Tabanlı Programlama - Proje 2
