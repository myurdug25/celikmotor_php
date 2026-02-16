<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrunResmi extends Model
{
    protected $table = 'urun_resimleri';

    protected $fillable = ['urun_id', 'resim', 'sira', 'aciklama'];

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
