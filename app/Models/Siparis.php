<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Siparis extends Model
{
    protected $table = 'siparisler';

    const DURUM = [
        'BEKLEMEDE' => 'Beklemede',
        'HAZIRLANIYOR' => 'Hazırlanıyor',
        'KARGODA' => 'Kargoda',
        'TESLIM_EDILDI' => 'Teslim Edildi',
        'IPTAL_BEKLEMEDE' => 'İptal talebi',
        'IPTAL' => 'İptal Edildi',
    ];

    protected $fillable = [
        'user_id', 'siparis_no', 'ad', 'soyad', 'email', 'telefon', 'adres', 'sehir', 'posta_kodu',
        'kargo_bilgisi_id', 'odeme_secenegi_id', 'indirim_kuponu_id',
        'kart_sahibi_adi', 'kart_son_dort', 'durum',
        'toplam_tutar', 'kargo_ucreti', 'indirim_tutari', 'kargo_takip_no',
    ];

    protected $casts = [
        'toplam_tutar' => 'decimal:2',
        'kargo_ucreti' => 'decimal:2',
        'indirim_tutari' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->siparis_no)) {
                $model->siparis_no = strtoupper(Str::random(10));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function urunler()
    {
        return $this->hasMany(SiparisItem::class, 'siparis_id');
    }

    public function kargoBilgisi()
    {
        return $this->belongsTo(KargoBilgisi::class);
    }

    public function odemeSecenegi()
    {
        return $this->belongsTo(OdemeSecenegi::class);
    }

    public function indirimKuponu()
    {
        return $this->belongsTo(IndirimKuponu::class);
    }
}
