<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaticiMesaj extends Model
{
    protected $table = 'satici_mesajlari';

    protected $fillable = ['user_id', 'baslik', 'mesaj', 'okundu'];

    protected $casts = ['okundu' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
