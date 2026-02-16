<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    protected $table = 'kategoriler';

    protected $fillable = [
        'ad', 'resim', 'aciklama', 'slug', 'ust_kategori_id',
        'aktif', 'anasayfada_goster', 'anasayfa_sira', 'navbar_goster', 'footer_goster',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'anasayfada_goster' => 'boolean',
        'navbar_goster' => 'boolean',
        'footer_goster' => 'boolean',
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

    public function ustKategori()
    {
        return $this->belongsTo(Kategori::class, 'ust_kategori_id');
    }

    public function altKategoriler()
    {
        return $this->hasMany(Kategori::class, 'ust_kategori_id');
    }

    public function altKategorileri()
    {
        return $this->hasMany(AltKategori::class);
    }

    public function urunler()
    {
        return $this->hasMany(Urun::class);
    }

    public function getAbsoluteUrlAttribute(): string
    {
        return route('kategori_detay', ['slug' => $this->slug]);
    }
}
