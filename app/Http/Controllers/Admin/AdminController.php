<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteAyari;
use App\Models\Kategori;
use App\Models\Urun;
use App\Models\Siparis;
use App\Models\User;
use App\Models\SaticiBasvuru;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'urun_sayisi' => Urun::count(),
            'siparis_sayisi' => Siparis::count(),
            'kullanici_sayisi' => User::count(),
            'bekleyen_basvuru' => SaticiBasvuru::where('durum', 'BEKLEMEDE')->count(),
        ];
        $son_siparisler = Siparis::with('user')->orderByDesc('created_at')->limit(10)->get();
        return view('admin.index', compact('stats', 'son_siparisler'));
    }
}
