<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Koleksiyon extends Model
{
    protected $table = 'koleksiyonlar';

    protected $fillable = ['ad', 'aciklama', 'resim', 'aktif', 'slug'];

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

    public function urunler()
    {
        return $this->belongsToMany(Urun::class, 'koleksiyon_urunleri')->withPivot('sira')->orderBy('sira');
    }
}
