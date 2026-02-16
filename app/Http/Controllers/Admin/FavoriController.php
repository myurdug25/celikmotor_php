<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Favori;

class FavoriController extends Controller
{
    public function index()
    {
        $favoriler = Favori::with(['user', 'urun'])->orderByDesc('id')->paginate(20);
        return view('admin.favori.index', compact('favoriler'));
    }
}
