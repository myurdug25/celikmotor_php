<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GecmisUrun extends Model
{
    public $timestamps = false;

    protected $table = 'gecmis_urunler';

    protected $fillable = ['user_id', 'urun_id'];

    protected $casts = ['baktigi_tarih' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
