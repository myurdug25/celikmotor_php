<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'baslik' => 'Çelik Motor Aksesuar',
                'aciklama' => 'Motosiklet & ATV Yedek Parça ve Aksesuar',
                'resim' => 'bannerlar/banner1.png',
                'buton_metni' => 'Alışverişe Başla',
                'buton_url' => url('/urunler'),
                'sayfa_turu' => 'ANA',
                'sira' => 1,
                'aktif' => true,
            ],
            [
                'baslik' => 'Kaliteli Ürün, Hızlı Teslimat',
                'aciklama' => 'Geniş ürün yelpazesi ile yanınızdayız',
                'resim' => 'bannerlar/banner2.png',
                'buton_metni' => 'Ürünleri İncele',
                'buton_url' => url('/urunler'),
                'sayfa_turu' => 'ANA',
                'sira' => 2,
                'aktif' => true,
            ],
        ];

        foreach ($items as $item) {
            Banner::updateOrCreate(
                ['baslik' => $item['baslik'], 'sayfa_turu' => $item['sayfa_turu']],
                $item
            );
        }
    }
}
