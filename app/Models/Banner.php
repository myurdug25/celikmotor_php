<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'bannerlar';

    const SAYFA_TURU = ['ANA' => 'Ana Sayfa', 'KATEGORI' => 'Kategori Sayfası', 'URUN' => 'Ürün Sayfası'];

    protected $fillable = ['baslik', 'aciklama', 'resim', 'buton_metni', 'buton_url', 'aktif', 'sira', 'sayfa_turu'];

    protected $casts = ['aktif' => 'boolean'];
}
