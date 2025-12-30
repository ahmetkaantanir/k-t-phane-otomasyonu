# Kütüphane Otomasyonu - Kurulum Kılavuzu

## 📋 Gereksinimler

- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri (veya MariaDB)
- Apache/Nginx web sunucusu
- Modern web tarayıcısı

## 🔧 Adım Adım Kurulum

### 1. Dosyaları Yerleştirme

Proje dosyalarını web sunucunuzun kök dizinine kopyalayın:
- XAMPP için: `C:\xampp\htdocs\kutuphane_otomasyonu\`
- WAMP için: `C:\wamp64\www\kutuphane_otomasyonu\`
- Linux için: `/var/www/html/kutuphane_otomasyonu/`

### 2. Veritabanı Ayarları

`config/database.php` dosyasını açın ve veritabanı bilgilerinizi güncelleyin:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // MySQL kullanıcı adınız
define('DB_PASS', '');            // MySQL şifreniz
define('DB_NAME', 'kutuphane_otomasyonu');
```

### 3. Veritabanı Oluşturma

#### Yöntem 1: phpMyAdmin ile

1. Tarayıcınızda `http://localhost/phpmyadmin` adresine gidin
2. Sol menüden "Yeni" (New) butonuna tıklayın
3. Veritabanı adı: `kutuphane_otomasyonu`
4. Karakter seti: `utf8mb4_turkish_ci`
5. "Oluştur" (Create) butonuna tıklayın
6. Oluşturulan veritabanını seçin
7. Üst menüden "İçe Aktar" (Import) sekmesine gidin
8. `database/schema.sql` dosyasını seçin ve "Git" (Go) butonuna tıklayın

#### Yöntem 2: Komut Satırı ile

```bash
mysql -u root -p < database/schema.sql
```

Veya MySQL'e bağlanıp:

```sql
CREATE DATABASE kutuphane_otomasyonu CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE kutuphane_otomasyonu;
SOURCE database/schema.sql;
```

### 4. Dosya İzinleri (Linux/Mac)

Gerekirse dosya izinlerini ayarlayın:

```bash
chmod -R 755 kutuphane_otomasyonu/
chmod -R 777 kutuphane_otomasyonu/uploads/  # Eğer upload klasörü varsa
```

### 5. Web Sunucusunu Başlatma

- **XAMPP:** XAMPP Control Panel'den Apache ve MySQL'i başlatın
- **WAMP:** WAMP ikonuna tıklayıp "Start All Services" seçin
- **Linux:** 
  ```bash
  sudo systemctl start apache2
  sudo systemctl start mysql
  ```

### 6. Sisteme Erişim

Tarayıcınızda şu adrese gidin:
- `http://localhost/kutuphane_otomasyonu/`
- veya `http://localhost/kutuphane_otomasyonu/login.php`

## 👤 Varsayılan Giriş Bilgileri

### Yönetici (Admin)
- **E-posta:** admin@kutuphane.com
- **Şifre:** admin123

### Yeni Üye
Yeni kullanıcılar `register.php` sayfasından kayıt olabilir.

## 🔍 Sorun Giderme

### Veritabanı Bağlantı Hatası

**Hata:** "Bağlantı hatası: Access denied for user..."

**Çözüm:**
1. `config/database.php` dosyasındaki kullanıcı adı ve şifreyi kontrol edin
2. MySQL servisinin çalıştığından emin olun
3. MySQL kullanıcısının gerekli izinlere sahip olduğundan emin olun

### Sayfa Bulunamadı (404)

**Hata:** "The requested URL was not found on this server"

**Çözüm:**
1. Dosyaların doğru dizinde olduğundan emin olun
2. `.htaccess` dosyasının varlığını kontrol edin
3. Apache mod_rewrite modülünün aktif olduğundan emin olun

### Oturum Sorunları

**Hata:** Giriş yapılamıyor veya oturum açılmıyor

**Çözüm:**
1. PHP session desteğinin aktif olduğundan emin olun
2. Tarayıcı çerezlerinin etkin olduğunu kontrol edin
3. `php.ini` dosyasında `session.save_path` ayarını kontrol edin

### Bootstrap/CSS Yüklenmiyor

**Hata:** Sayfa stilleri görünmüyor

**Çözüm:**
1. İnternet bağlantınızı kontrol edin (CDN kullanılıyor)
2. Tarayıcı konsolunda hata mesajlarını kontrol edin
3. `assets/css/style.css` dosyasının varlığını kontrol edin

## 📝 İlk Kullanım

1. Yönetici olarak giriş yapın
2. "Yönetim" menüsünden "Kitap Yönetimi"ne gidin
3. Yeni kitap ekleyin
4. "Üye Yönetimi"nden yeni üyeler ekleyebilir veya üyelerin kayıt olmasını bekleyebilirsiniz
5. "Ödünç İşlemleri"nden kitapları üyelere ödünç verebilirsiniz

## 🔐 Güvenlik Önerileri

1. **Şifre Değiştirme:** İlk girişten sonra admin şifresini mutlaka değiştirin
2. **Veritabanı Yedekleme:** Düzenli olarak veritabanını yedekleyin
3. **Dosya İzinleri:** Hassas dosyaların izinlerini kontrol edin
4. **HTTPS:** Üretim ortamında mutlaka HTTPS kullanın
5. **Güncellemeler:** PHP ve MySQL'in güncel versiyonlarını kullanın

## 📞 Destek

Sorun yaşarsanız:
1. Hata mesajlarını kontrol edin
2. Tarayıcı konsolunu kontrol edin
3. PHP hata loglarını kontrol edin
4. Veritabanı bağlantısını test edin

## ✅ Kurulum Kontrol Listesi

- [ ] PHP 7.4+ yüklü
- [ ] MySQL 5.7+ yüklü ve çalışıyor
- [ ] Web sunucusu çalışıyor
- [ ] Veritabanı oluşturuldu
- [ ] `schema.sql` import edildi
- [ ] `config/database.php` ayarlandı
- [ ] Giriş sayfası açılıyor
- [ ] Admin girişi çalışıyor

Kurulum tamamlandı! İyi kullanımlar! 🎉

