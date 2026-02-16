<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteAyari extends Model
{
    protected $table = 'site_ayarlari';

    protected $fillable = [
        'site_adi', 'footer_kisa_metin', 'footer_kategoriler_baslik', 'telefon', 'email', 'adres',
        'facebook_url', 'instagram_url', 'twitter_url', 'youtube_url',
        'copyright_metin', 'logo', 'favicon', 'promo_metin', 'arama_placeholder',
        'varsayilan_meta_aciklama', 'varsayilan_sayfa_baslik',
        'chatbot_baslik', 'chatbot_ilk_mesaj', 'chatbot_placeholder',
    ];

    public static function getAyar(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            ['site_adi' => 'Çelik Motor Aksesuar']
        );
    }
}
