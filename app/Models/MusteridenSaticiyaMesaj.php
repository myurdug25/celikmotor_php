<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusteridenSaticiyaMesaj extends Model
{
    protected $table = 'musteriden_saticiya_mesajlar';

    protected $fillable = ['user_id', 'satici_id', 'urun_id', 'mesaj', 'okundu'];

    protected $casts = ['okundu' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function satici()
    {
        return $this->belongsTo(User::class, 'satici_id');
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
