<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_staff',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_staff' => 'boolean',
    ];

    public function profil()
    {
        return $this->hasOne(KullaniciProfil::class);
    }

    public function saticiUrunleri()
    {
        return $this->hasMany(Urun::class, 'satici_id');
    }

    public function favoriler()
    {
        return $this->belongsToMany(Urun::class, 'favoriler', 'user_id', 'urun_id')->withTimestamps();
    }
}
