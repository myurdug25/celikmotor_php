<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KayitliKart;

class KayitliKartController extends Controller
{
    public function index()
    {
        $kartlar = KayitliKart::with('user')->orderByDesc('id')->paginate(20);
        return view('admin.kayitli-kart.index', compact('kartlar'));
    }
}
