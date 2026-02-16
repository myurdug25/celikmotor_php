<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KargoBilgisi extends Model
{
    public $timestamps = false;

    protected $table = 'kargo_bilgileri';

    protected $fillable = [
        'ad', 'aciklama', 'ucretsiz_kargo_minimum_tutar', 'kargo_ucreti', 'tahmini_teslimat_suresi', 'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'ucretsiz_kargo_minimum_tutar' => 'decimal:2',
        'kargo_ucreti' => 'decimal:2',
    ];
}
