# Çelik Motor Aksesuar - Canlıya Alma Rehberi

Bu rehber, projeyi hosting'e nasıl yükleyeceğinizi ve veritabanını nasıl kuracağınızı adım adım anlatır.

---

## 1. PROJE HAZIRLIK (Lokal)

### 1.1 Production için optimize
```bash
cd laravel-app

# Geliştirme bağımlılıklarını hariç tutarak composer install (production)
composer install --no-dev --optimize-autoloader

# Cache'leri temizle
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### 1.2 .env dosyasını production için kopyala
```bash
copy .env .env.production
# veya: cp .env .env.production  (Linux/Mac)
```

`.env.production` içinde şunları ayarla:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://siteniz.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=veritabani_adi
DB_USERNAME=veritabani_kullanici
DB_PASSWORD=veritabani_sifre
```

### 1.3 Yüklenmeyecek dosyalar
`.gitignore` veya manuel olarak **yükleme**: `vendor/`, `node_modules/`, `.env`, `.git/`, `storage/logs/*`, `storage/framework/cache/*`, `storage/framework/sessions/*`, `storage/framework/views/*`

---

## 2. HOSTING'E DOSYA YÜKLEME

### Yöntem A: FTP/SFTP (FileZilla, WinSCP vb.)
1. **FileZilla** veya **WinSCP** ile hosting hesabına bağlan
2. `public_html` veya sunucunun web kök dizinine girin
3. **Laravel yapısına dikkat:**
   - `laravel-app` klasörünün **içindekileri** (public hariç) bir üst dizine yükleyin
   - `laravel-app/public` içeriğini **doğrudan** `public_html` içine yükleyin

### Doğru klasör yapısı (örnek):
```
/home/kullanici/public_html/     ← public klasörünün içeriği (index.php, css, js, images)
/home/kullanici/laravel/         ← app, bootstrap, config, database, resources, routes, storage, vendor vb.
```

### Yöntem B: index.php düzenlemesi
`public/index.php` dosyasında path'leri güncelle:
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```
Eğer `public` dışındaki dosyalar `laravel` klasöründeyse:
```php
require __DIR__.'/../laravel/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel/bootstrap/app.php';
```

### Yöntem C: cPanel / Plesk
- **File Manager** ile ZIP yükle, sunucuda aç
- Veya **Git** varsa: `git clone` ile projeyi çek

---

## 3. VERİTABANI KURULUMU

### 3.1 Hosting panelinden MySQL oluştur
1. cPanel / Plesk → **MySQL Databases**
2. Yeni veritabanı oluştur (örn: `kullanici_celikmotor`)
3. Yeni kullanıcı oluştur ve şifre belirle
4. Kullanıcıyı veritabanına ekle, **Tüm yetkileri** ver

### 3.2 phpMyAdmin ile veritabanını yükle
1. **phpMyAdmin** aç
2. Oluşturduğun veritabanını seç
3. **İçe Aktar (Import)** sekmesine git
4. Lokal MySQL dump dosyası oluştur:
   ```bash
   # Lokal bilgisayarda (XAMPP, WAMP veya MySQL CLI)
   mysqldump -u root -p veritabani_adi > backup.sql
   ```
5. `backup.sql` dosyasını phpMyAdmin'de **Dosya Seç** ile seç
6. **Git** butonuna tıkla

### 3.3 Veya: Migration ile sıfırdan kur
```bash
# SSH ile sunucuya bağlan, proje dizinine git
cd /home/kullanici/laravel
php artisan migrate --force
```

---

## 4. SUNUCUDA .env VE AYARLAR

### 4.1 .env dosyası
- `.env.example`'ı `.env` olarak kopyala
- Veya lokal `.env.production`'ı `.env` olarak yükle

### 4.2 .env değerlerini güncelle
```
APP_NAME="Çelik Motor Aksesuar"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:xxxxx...  ← php artisan key:generate ile oluştur
APP_URL=https://siteniz.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=veritabani_adi
DB_USERNAME=veritabani_kullanici
DB_PASSWORD=veritabani_sifre
```

### 4.3 Sunucuda komutlar (SSH varsa)
```bash
cd /home/kullanici/laravel
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4.4 Storage ve bootstrap/cache izinleri
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
# (www-data yerine sunucunun web kullanıcısı olabilir: apache, nginx vb.)
```

---

## 5. WEB SUNUCU YAPILANDIRMASI

### Apache (.htaccess - public içinde zaten var)
`public/.htaccess`:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```
Eğer **document root** `public` değilse, `public` içindeki `.htaccess`'i ana dizine kopyala ve `index.php` path'lerini düzenle.

### Nginx
```nginx
root /home/kullanici/public_html;
index index.php;
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### Document Root
- **Document Root** mutlaka `public` klasörü olmalı  
- Örnek: `public_html` = `laravel/public` içeriği

---

## 6. KONTROL LİSTESİ

- [ ] `composer install --no-dev` çalıştırıldı
- [ ] `.env` production ayarları yapıldı
- [ ] Veritabanı oluşturuldu ve bağlantı test edildi
- [ ] Migration veya SQL import tamamlandı
- [ ] `storage` ve `bootstrap/cache` yazılabilir (775)
- [ ] Document root = `public` klasörü
- [ ] `APP_DEBUG=false` ve `APP_ENV=production`
- [ ] `php artisan config:cache` çalıştırıldı

---

## 7. SORUN GİDERME

### Beyaz sayfa / 500 hatası
- `storage/logs/laravel.log` dosyasına bak
- `APP_DEBUG=true` yap geçici olarak (güvenlik riski!)
- `php artisan config:clear` dene

### Veritabanı bağlantı hatası
- `.env` içinde `DB_*` değerlerini kontrol et
- Hosting panelinde DB kullanıcı ve veritabanı adını doğrula

### Resimler / CSS görünmüyor
- `public/images` ve `public/css` yolunun doğru olduğundan emin ol
- `APP_URL` doğru domain ile ayarlı mı kontrol et

---

## 8. ÖZET ADIMLAR

1. Lokal: `composer install --no-dev`
2. FTP: Dosyaları yükle (vendor dahil, .env hariç - sunucuda oluştur)
3. Hosting: MySQL veritabanı + kullanıcı oluştur
4. phpMyAdmin: SQL dump import et
5. Sunucuda: `.env` oluştur, `php artisan key:generate` çalıştır
6. İzinler: `storage` ve `bootstrap/cache` → 775
7. Document root: `public` klasörü olarak ayarla

Bu adımlarla site canlıya alınabilir.
