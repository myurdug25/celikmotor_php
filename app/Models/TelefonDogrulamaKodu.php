<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelefonDogrulamaKodu extends Model
{
    protected $table = 'telefon_dogrulama_kodlari';

    protected $fillable = ['user_id', 'telefon', 'kod'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
