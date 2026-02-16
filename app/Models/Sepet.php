<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sepet extends Model
{
    protected $table = 'sepetler';

    protected $fillable = ['user_id', 'session_key'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function itemler()
    {
        return $this->hasMany(SepetItem::class, 'sepet_id');
    }

    public function toplamFiyat(): float
    {
        return (float) $this->itemler->sum(fn ($i) => $i->araToplam());
    }

    public function toplamUrunSayisi(): int
    {
        return (int) $this->itemler->sum('adet');
    }
}
