<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Yorum extends Model
{
    protected $table = 'yorumlar';

    protected $fillable = ['urun_id', 'isim', 'email', 'baslik', 'icerik', 'puan', 'onaylandi'];

    protected $casts = ['onaylandi' => 'boolean'];

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
