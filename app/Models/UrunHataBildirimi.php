<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrunHataBildirimi extends Model
{
    protected $table = 'urun_hata_bildirimleri';

    protected $fillable = ['urun_id', 'secimler', 'notlar'];

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
