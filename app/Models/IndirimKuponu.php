<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class IndirimKuponu extends Model
{
    protected $table = 'indirim_kuponlari';

    protected $fillable = [
        'kod', 'aciklama', 'indirim_turu', 'indirim_degeri', 'minimum_tutar',
        'aktif', 'baslangic_tarihi', 'bitis_tarihi',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'indirim_degeri' => 'decimal:2',
        'minimum_tutar' => 'decimal:2',
        'baslangic_tarihi' => 'datetime',
        'bitis_tarihi' => 'datetime',
    ];

    public function gecerliMi(float $tutar = 0): bool
    {
        if (!$this->aktif) return false;
        $now = Carbon::now();
        if ($now->lt($this->baslangic_tarihi) || $now->gt($this->bitis_tarihi)) return false;
        if ($tutar > 0 && $tutar < $this->minimum_tutar) return false;
        return true;
    }

    public function indirimHesapla(float $tutar): float
    {
        if ($this->indirim_turu === 'YUZDE') {
            return round($tutar * ($this->indirim_degeri / 100), 2);
        }
        return min($this->indirim_degeri, $tutar);
    }
}
