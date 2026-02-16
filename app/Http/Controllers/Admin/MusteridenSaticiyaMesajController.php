<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MusteridenSaticiyaMesaj;

class MusteridenSaticiyaMesajController extends Controller
{
    public function index()
    {
        $mesajlar = MusteridenSaticiyaMesaj::with(['user', 'satici', 'urun'])->orderByDesc('id')->paginate(20);
        return view('admin.musteriden-saticiya-mesaj.index', compact('mesajlar'));
    }
}
