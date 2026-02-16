<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KullaniciKuponKullanimi extends Model
{
    protected $table = 'kullanici_kupon_kullanimlari';

    protected $fillable = ['user_id', 'kupon_id', 'siparis_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kupon()
    {
        return $this->belongsTo(IndirimKuponu::class, 'kupon_id');
    }

    public function siparis()
    {
        return $this->belongsTo(Siparis::class);
    }
}
