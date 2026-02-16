<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaticiTaksitAyari extends Model
{
    protected $table = 'satici_taksit_ayarlari';

    protected $fillable = ['satici_id', 'banka_id', 'taksit_sayisi', 'faiz_orani'];

    protected $casts = ['faiz_orani' => 'decimal:2'];

    public function satici()
    {
        return $this->belongsTo(User::class, 'satici_id');
    }

    public function banka()
    {
        return $this->belongsTo(Banka::class);
    }
}
