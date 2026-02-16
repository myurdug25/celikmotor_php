<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiparisItem extends Model
{
    const DURUM = [
        'BEKLEMEDE' => 'Beklemede',
        'HAZIRLANIYOR' => 'Hazırlanıyor',
        'KARGODA' => 'Kargoda',
        'TESLIM_EDILDI' => 'Teslim Edildi',
        'IPTAL' => 'İptal Edildi',
    ];

    protected $table = 'siparis_itemleri';

    public $timestamps = false;

    protected $fillable = [
        'siparis_id', 'urun_id', 'adet', 'beden', 'birim_fiyat', 'toplam_fiyat', 'satici_durum', 'satici_not',
    ];

    protected $casts = [
        'birim_fiyat' => 'decimal:2',
        'toplam_fiyat' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            $model->toplam_fiyat = $model->birim_fiyat * $model->adet;
        });
    }

    public function siparis()
    {
        return $this->belongsTo(Siparis::class);
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
