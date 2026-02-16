<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Urun extends Model
{
    protected $table = 'urunler';

    const KIME_GORE = [
        'ERKEK' => 'Erkek',
        'KADIN' => 'Kadın',
        'UNISEX' => 'Unisex',
    ];

    protected $fillable = [
        'ad', 'aciklama', 'kisa_aciklama', 'kategori_id', 'alt_kategori_id', 'marka_id', 'satici_id',
        'fiyat', 'eski_fiyat', 'stok_adedi', 'aktif', 'onerilen', 'yeni_urun', 'indirimli',
        'slug', 'resim', 'kime_gore',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'onerilen' => 'boolean',
        'yeni_urun' => 'boolean',
        'indirimli' => 'boolean',
        'fiyat' => 'decimal:2',
        'eski_fiyat' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->ad);
            }
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function altKategori()
    {
        return $this->belongsTo(AltKategori::class);
    }

    public function marka()
    {
        return $this->belongsTo(Marka::class);
    }

    public function satici()
    {
        return $this->belongsTo(User::class, 'satici_id');
    }

    public function bedenler()
    {
        return $this->hasMany(UrunBeden::class);
    }

    public function resimler()
    {
        return $this->hasMany(UrunResmi::class)->orderBy('sira');
    }

    public function yorumlar()
    {
        return $this->hasMany(Yorum::class)->where('onaylandi', true)->orderByDesc('created_at');
    }

    public function ozellikler()
    {
        return $this->hasMany(UrunOzellik::class)->orderBy('sira');
    }

    public function fiyatDegisimYuzdesi(): int
    {
        if ($this->eski_fiyat && $this->eski_fiyat > $this->fiyat) {
            return (int) round(($this->eski_fiyat - $this->fiyat) / $this->eski_fiyat * 100);
        }
        return 0;
    }

    public function toplamBedenStogu(): int
    {
        return (int) $this->bedenler()->sum('stok_adedi');
    }

    public function bedenlerVarMi(): bool
    {
        return $this->bedenler()->where('stok_adedi', '>', 0)->exists();
    }

    public function stoktaVarMi(): bool
    {
        if ($this->bedenlerVarMi()) {
            return $this->toplamBedenStogu() > 0;
        }
        return $this->stok_adedi > 0;
    }

    public function getAbsoluteUrlAttribute(): string
    {
        return route('urun_detay', ['slug' => $this->slug]);
    }
}
