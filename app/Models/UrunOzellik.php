<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrunOzellik extends Model
{
    protected $table = 'urun_ozellikleri';

    protected $fillable = ['urun_id', 'ozellik_adi', 'ozellik_degeri', 'sira'];

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
