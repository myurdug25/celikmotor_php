<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GecmisUrun;

class GecmisUrunController extends Controller
{
    public function index()
    {
        $gecmis = GecmisUrun::with(['user', 'urun'])->orderByDesc('baktigi_tarih')->paginate(20);
        return view('admin.gecmis-urun.index', compact('gecmis'));
    }
}
