<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banka extends Model
{
    public $timestamps = false;

    protected $table = 'bankalar';

    protected $fillable = ['ad', 'logo', 'sira'];
}
