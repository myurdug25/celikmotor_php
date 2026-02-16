<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OdemeSecenegi extends Model
{
    public $timestamps = false;

    protected $table = 'odeme_secenekleri';

    protected $fillable = ['ad', 'aciklama', 'ikon', 'kart_gerekli', 'aktif', 'sira'];

    protected $casts = ['kart_gerekli' => 'boolean', 'aktif' => 'boolean'];
}
