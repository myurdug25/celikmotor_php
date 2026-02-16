<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favori extends Model
{
    protected $table = 'favoriler';

    protected $fillable = ['user_id', 'urun_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function urun()
    {
        return $this->belongsTo(Urun::class);
    }
}
