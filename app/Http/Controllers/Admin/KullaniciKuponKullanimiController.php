<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KullaniciKuponKullanimi;

class KullaniciKuponKullanimiController extends Controller
{
    public function index()
    {
        $kullanimlar = KullaniciKuponKullanimi::with(['user', 'kupon', 'siparis'])->orderByDesc('created_at')->paginate(20);
        return view('admin.kullanici-kupon-kullanimi.index', compact('kullanimlar'));
    }
}
