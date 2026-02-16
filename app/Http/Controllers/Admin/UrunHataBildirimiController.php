<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UrunHataBildirimi;

class UrunHataBildirimiController extends Controller
{
    public function index()
    {
        $bildirimler = UrunHataBildirimi::with('urun')->orderByDesc('id')->paginate(20);
        return view('admin.urun-hata-bildirimi.index', compact('bildirimler'));
    }
}
