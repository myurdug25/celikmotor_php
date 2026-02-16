<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrunTaksitAyari extends Model
{
    protected $table = 'urun_taksit_ayarlari';

    protected $fillable = ['urun_id', 'banka_id', 'taksit_sayisi', 'faiz_orani'];

    protected $casts = ['faiz_orani' => 'decimal:2'];

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }

    public function banka()
    {
        return $this->belongsTo(Banka::class);
    }
}
