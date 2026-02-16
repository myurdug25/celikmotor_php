<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sepet;

class SepetController extends Controller
{
    public function index()
    {
        $sepetler = Sepet::with('user')->orderByDesc('id')->paginate(20);
        return view('admin.sepet.index', compact('sepetler'));
    }
}
