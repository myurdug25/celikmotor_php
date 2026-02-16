<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EpostaDogrulamaToken extends Model
{
    protected $table = 'eposta_dogrulama_tokenlari';

    protected $fillable = ['user_id', 'token'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
