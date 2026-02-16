<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteAyari;
use App\Models\KargoBilgisi;
use App\Models\OdemeSecenegi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        SiteAyari::firstOrCreate(['id' => 1], [
            'site_adi' => 'Çelik Motor Aksesuar',
            'footer_kisa_metin' => 'Motosiklet ve ATV yedek parça, aksesuar ve ekipman. Hızlı teslimat, güvenli alışveriş.',
            'promo_metin' => '1500 TL VE ÜZERİ ÜCRETSİZ KARGO',
            'arama_placeholder' => 'Ürün veya kategori ara...',
        ]);
        KargoBilgisi::firstOrCreate(['ad' => 'Standart Kargo'], [
            'ucretsiz_kargo_minimum_tutar' => 1500,
            'kargo_ucreti' => 49.90,
            'tahmini_teslimat_suresi' => 3,
            'aktif' => true,
        ]);
        OdemeSecenegi::firstOrCreate(['ad' => 'Kredi Kartı'], [
            'kart_gerekli' => true, 'aktif' => true, 'sira' => 1,
        ]);
        OdemeSecenegi::firstOrCreate(['ad' => 'Kapıda Ödeme'], [
            'kart_gerekli' => false, 'aktif' => true, 'sira' => 2,
        ]);
        $this->call(BannerSeeder::class);
    }
}
