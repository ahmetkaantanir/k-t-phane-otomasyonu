# Kütüphane Otomasyonu

Modern ve kullanıcı dostu bir kütüphane yönetim sistemi. PHP, MySQL ve Bootstrap kullanılarak geliştirilmiştir.

## 🚀 Özellikler

### Yönetici Özellikleri
- ✅ Kitap yönetimi (Ekleme, Düzenleme, Silme)
- ✅ Üye yönetimi (Ekleme, Düzenleme, Silme)
- ✅ Ödünç işlemleri (Ödünç verme, İade alma)
- ✅ Gecikme takibi
- ✅ Detaylı raporlama
- ✅ En çok okunan kitaplar
- ✅ En aktif üyeler
- ✅ Kategori istatistikleri

### Kullanıcı Özellikleri
- ✅ Kitap arama (Ad, Yazar, Kategori)
- ✅ Kitap ödünç alma
- ✅ Ödünç kitaplarını görüntüleme
- ✅ Profil yönetimi
- ✅ Gecikme takibi

## 📋 Gereksinimler

- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri
- Apache/Nginx web sunucusu
- Modern web tarayıcısı (Chrome, Firefox, Edge)

## 🔧 Kurulum

### 1. Dosyaları İndirin
Proje dosyalarını web sunucunuzun kök dizinine kopyalayın.

### 2. Veritabanı Ayarları
`config/database.php` dosyasını açın ve veritabanı bilgilerinizi güncelleyin:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kutuphane_otomasyonu');
```

### 3. Veritabanı Oluşturma
MySQL'de veritabanını oluşturun ve `database/schema.sql` dosyasını çalıştırın:

```bash
mysql -u root -p < database/schema.sql
```

Veya phpMyAdmin üzerinden `schema.sql` dosyasını import edin.

### 4. Dosya İzinleri
Gerekli dizinlerin yazılabilir olduğundan emin olun (gerekirse).

## 👤 Varsayılan Kullanıcılar

### Yönetici
- **E-posta:** admin@kutuphane.com
- **Şifre:** admin123

### Yeni Üye
Yeni kullanıcılar kayıt sayfasından (`register.php`) kayıt olabilir.

## 📁 Proje Yapısı

```
kutuphane_otomasyonu/
├── admin/              # Yönetici paneli
│   ├── books.php       # Kitap yönetimi
│   ├── users.php       # Üye yönetimi
│   ├── borrows.php     # Ödünç işlemleri
│   └── reports.php     # Raporlar
├── user/               # Kullanıcı paneli
│   ├── profile.php     # Profil
│   ├── my-books.php    # Ödünç kitaplar
│   └── borrow.php      # Kitap ödünç alma
├── assets/             # Statik dosyalar
│   ├── css/
│   │   └── style.css   # Özel stiller
│   └── js/
│       └── main.js     # JavaScript fonksiyonları
├── config/             # Yapılandırma
│   └── database.php    # Veritabanı bağlantısı
├── database/           # Veritabanı
│   └── schema.sql      # Veritabanı şeması
├── includes/           # Ortak dosyalar
│   ├── header.php      # Üst menü
│   ├── footer.php      # Alt bilgi
│   └── functions.php   # Yardımcı fonksiyonlar
├── index.php           # Anasayfa
├── login.php           # Giriş sayfası
├── register.php        # Kayıt sayfası
└── logout.php          # Çıkış işlemi
```

## 🔐 Güvenlik

- Şifreler `password_hash()` ile hashlenir
- SQL injection koruması (prepared statements)
- XSS koruması (htmlspecialchars)
- Oturum yönetimi
- Rol tabanlı erişim kontrolü

## 🎨 Teknolojiler

- **Backend:** PHP 7.4+
- **Veritabanı:** MySQL
- **Frontend:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **JavaScript:** Vanilla JS

## 📝 Veritabanı Tabloları

- `users` - Kullanıcılar
- `books` - Kitaplar
- `categories` - Kategoriler
- `borrows` - Ödünç işlemleri
- `logs` - İşlem logları

## 🐛 Sorun Giderme

### Veritabanı Bağlantı Hatası
- `config/database.php` dosyasındaki bilgileri kontrol edin
- MySQL servisinin çalıştığından emin olun
- Veritabanının oluşturulduğunu kontrol edin

### Oturum Sorunları
- PHP session desteğinin aktif olduğundan emin olun
- Tarayıcı çerezlerinin etkin olduğunu kontrol edin

### Görüntüleme Sorunları
- Bootstrap CDN bağlantısını kontrol edin
- Tarayıcı konsolunda hata mesajlarını kontrol edin

## 📄 Lisans

Bu proje eğitim amaçlı geliştirilmiştir.

## 👨‍💻 Geliştirici

Kütüphane Otomasyonu - Modern PHP ile geliştirilmiştir.

## 🔄 Güncellemeler

- ✅ Kullanıcı giriş/kayıt sistemi
- ✅ Kitap yönetimi
- ✅ Üye yönetimi
- ✅ Ödünç işlemleri
- ✅ Raporlama sistemi
- ✅ Responsive tasarım
- ✅ Gecikme takibi

## 📞 Destek

Sorularınız için issue açabilir veya dokümantasyonu inceleyebilirsiniz.

