<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marka extends Model
{
    protected $table = 'markalar';

    protected $fillable = ['ad', 'logo', 'aciklama', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function urunler()
    {
        return $this->hasMany(Urun::class);
    }
}
