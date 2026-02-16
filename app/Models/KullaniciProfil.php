<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KullaniciProfil extends Model
{
    const ROL = ['MUSTERI' => 'Müşteri', 'SATICI' => 'Satıcı', 'ADMIN' => 'Admin'];
    const DIL = ['tr' => 'Türkçe', 'en' => 'English'];

    protected $table = 'kullanici_profilleri';

    protected $fillable = [
        'user_id', 'rol', 'telefon', 'adres', 'sehir', 'posta_kodu', 'dil',
        'bildirim_eposta', 'bildirim_sms', 'kampanya_eposta', 'kvkk_onay', 'kvkk_onay_tarihi',
    ];

    protected $casts = [
        'bildirim_eposta' => 'boolean',
        'bildirim_sms' => 'boolean',
        'kampanya_eposta' => 'boolean',
        'kvkk_onay' => 'boolean',
        'kvkk_onay_tarihi' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if ($model->rol === 'SATICI' && $model->user) {
                $model->user->is_staff = false;
                $model->user->save();
            }
        });
    }
}
