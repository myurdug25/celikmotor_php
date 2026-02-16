<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaticiBasvuru extends Model
{
    const DURUM = ['BEKLEMEDE' => 'Beklemede', 'ONAYLANDI' => 'Onaylandı', 'REDDEDILDI' => 'Reddedildi'];

    protected $table = 'satici_basvurulari';

    protected $fillable = ['user_id', 'durum', 'aciklama', 'admin_notu'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
