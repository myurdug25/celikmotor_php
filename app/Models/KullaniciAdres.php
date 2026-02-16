<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KullaniciAdres extends Model
{
    protected $table = 'kullanici_adresleri';

    protected $fillable = [
        'user_id', 'baslik', 'ad_soyad', 'telefon', 'il', 'ilce', 'adres', 'posta_kodu', 'varsayilan',
    ];

    protected $casts = ['varsayilan' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if ($model->varsayilan) {
                static::where('user_id', $model->user_id)->where('id', '!=', $model->id)->update(['varsayilan' => false]);
            }
        });
    }
}
