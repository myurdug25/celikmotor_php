<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SepetItem extends Model
{
    protected $table = 'sepet_itemleri';

    protected $fillable = ['sepet_id', 'urun_id', 'adet', 'beden'];

    public function sepet()
    {
        return $this->belongsTo(Sepet::class);
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }

    public function araToplam(): float
    {
        return (float) ($this->urun->fiyat * $this->adet);
    }

    public function maxAdet(): int
    {
        if ($this->beden) {
            $ub = $this->urun->bedenler()->where('beden', $this->beden)->first();
            return $ub ? (int) $ub->stok_adedi : 0;
        }
        return (int) ($this->urun->stok_adedi ?? 0);
    }
}
