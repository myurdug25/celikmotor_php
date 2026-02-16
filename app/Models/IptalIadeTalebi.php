<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IptalIadeTalebi extends Model
{
    protected $table = 'iptal_iade_talepleri';

    const TUR_IPTAL = 'IPTAL';
    const TUR_IADE = 'IADE';

    const DURUM_BEKLIYOR = 'BEKLIYOR';
    const DURUM_INCELENIYOR = 'INCELENIYOR';
    const DURUM_ONAYLANDI = 'ONAYLANDI';
    const DURUM_REDDEDILDI = 'REDDEDILDI';

    const IPTAL_SEBEPLERI = [
        'yanlis_urun' => 'Yanlış ürün sipariş ettim',
        'fiyat_yuksek' => 'Fiyat uygun değil',
        'gec_teslimat' => 'Teslimat çok gecikecek',
        'stok_sorunu' => 'Satıcı stok bildirimi yaptı',
        'degisiklik' => 'Siparişte değişiklik yapmak istiyorum',
        'ozel_sebep' => 'Kişisel sebep',
        'urun_bulgmadi' => 'Ürünü artık istemiyorum',
        'baska_siteden' => 'Başka siteden aldım',
        'hesap_hata' => 'Hesap hatası / Yanlış tıklama',
        'diger' => 'Diğer',
    ];

    const IADE_SEBEPLERI = [
        'uyumsuz_beden' => 'Beden uyumsuz',
        'hasarli_urun' => 'Ürün hasarlı geldi',
        'eksik_parca' => 'Eksik parça var',
        'yanlis_urun_gonderildi' => 'Yanlış ürün gönderildi',
        'beklenti_karsilamadi' => 'Beklentimi karşılamadı',
        'kalite_dusuk' => 'Kalite beklentiyi karşılamadı',
        'tanim_farkli' => 'Ürün tanımı farklı',
        'renk_farkli' => 'Renk farklı',
        'iade_sarti' => '14 gün cayma hakkı',
        'diger' => 'Diğer',
    ];

    protected $fillable = [
        'siparis_id', 'siparis_item_id', 'musteri_id', 'satici_id', 'tur',
        'sebepler', 'aciklama', 'durum', 'satici_not',
    ];

    public function siparis()
    {
        return $this->belongsTo(Siparis::class);
    }

    public function siparisItem()
    {
        return $this->belongsTo(SiparisItem::class, 'siparis_item_id');
    }

    public function musteri()
    {
        return $this->belongsTo(User::class, 'musteri_id');
    }

    public function satici()
    {
        return $this->belongsTo(User::class, 'satici_id');
    }

    public function getDurumLabelAttribute(): string
    {
        return match ($this->durum) {
            self::DURUM_BEKLIYOR => 'Bekliyor',
            self::DURUM_INCELENIYOR => 'İnceleniyor',
            self::DURUM_ONAYLANDI => 'Onaylandı',
            self::DURUM_REDDEDILDI => 'Reddedildi',
            default => $this->durum ?? 'Bekliyor',
        };
    }
}
