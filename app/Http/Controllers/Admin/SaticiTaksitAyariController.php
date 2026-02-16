<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SaticiTaksitAyari;

class SaticiTaksitAyariController extends Controller
{
    public function index()
    {
        $ayarlar = SaticiTaksitAyari::with(['satici', 'banka'])->orderByDesc('id')->paginate(20);
        return view('admin.satici-taksit-ayari.index', compact('ayarlar'));
    }
}
