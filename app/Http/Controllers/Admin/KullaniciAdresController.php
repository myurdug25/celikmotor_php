<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KullaniciAdres;

class KullaniciAdresController extends Controller
{
    public function index()
    {
        $adresler = KullaniciAdres::with('user')->orderByDesc('id')->paginate(20);
        return view('admin.kullanici-adres.index', compact('adresler'));
    }
}
