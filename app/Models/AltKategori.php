<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AltKategori extends Model
{
    protected $table = 'alt_kategoriler';

    protected $fillable = ['ad', 'kategori_id', 'aciklama', 'slug', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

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

    public function urunler()
    {
        return $this->hasMany(Urun::class, 'alt_kategori_id');
    }

    public function getAbsoluteUrlAttribute(): string
    {
        return route('alt_kategori_detay', ['slug' => $this->slug]);
    }
}
