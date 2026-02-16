<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrunBeden extends Model
{
    const BEDEN_CHOICES = [
        'XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL',
        '28', '30', '32', '34', '36', '38', '40', '42', '44',
    ];

    protected $table = 'urun_bedenleri';

    public $timestamps = false;

    protected $fillable = ['urun_id', 'beden', 'stok_adedi'];

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
