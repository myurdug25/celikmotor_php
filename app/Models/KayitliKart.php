<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KayitliKart extends Model
{
    const KART_TIPI = ['VISA' => 'Visa', 'MASTERCARD' => 'Mastercard', 'TROY' => 'Troy', 'DIGER' => 'Diğer'];

    protected $table = 'kayitli_kartlar';

    protected $fillable = ['user_id', 'kart_uzerindeki_isim', 'kart_adi', 'son_dort', 'kart_tipi', 'varsayilan'];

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
