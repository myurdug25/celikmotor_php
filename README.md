# MotosikletShop - Laravel

Django projesinden PHP Laravel'e dönüştürülmüş motosiklet e-ticaret sitesi.

## Gereksinimler

- PHP 8.1+
- Composer
- SQLite veya MySQL

## Kurulum

1. Composer ile bağımlılıkları yükleyin:
   ```bash
   cd laravel-app
   composer install
   ```

2. `.env` dosyasını oluşturun:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. SQLite kullanıyorsanız veritabanı dosyasını oluşturun:
   ```bash
   touch database/database.sqlite
   ```
   `.env` içinde `DB_CONNECTION=sqlite` ve `DB_DATABASE=database/database.sqlite` olduğundan emin olun.

4. Migration'ları çalıştırın:
   ```bash
   php artisan migrate
   ```

5. Örnek verileri ekleyin (site ayarları, kargo, ödeme seçenekleri):
   ```bash
   php artisan db:seed
   ```

6. Storage linki oluşturun (resimler için):
   ```bash
   php artisan storage:link
   ```

7. Geliştirme sunucusunu başlatın:
   ```bash
   php artisan serve
   ```

Tarayıcıda http://localhost:8000 adresini açın.

## Özellikler

- Ürün listeleme, kategori, marka, arama
- Kullanıcı kayıt ve giriş
- Sepet ve sipariş
- Favoriler
- Hesabım (bilgiler, adresler, kartlar)
- Satıcı paneli ve başvuru
- iyzico ödeme entegrasyonu (`.env` ile yapılandırın)

## Ortam Değişkenleri (.env)

```
IYZICO_API_KEY=
IYZICO_SECRET_KEY=
IYZICO_BASE_URL=https://sandbox-api.iyzipay.com
```

## Notlar

- Django'daki `media` klasöründeki resimleri `laravel-app/storage/app/public/` altına kopyalayabilirsiniz.
- Mevcut Django veritabanındaki verileri taşımak için ayrı bir migration/import script gerekebilir.
