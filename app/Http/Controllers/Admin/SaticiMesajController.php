<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SaticiMesaj;
use Illuminate\Http\Request;

class SaticiMesajController extends Controller
{
    public function index()
    {
        $mesajlar = SaticiMesaj::with('user')->orderByDesc('id')->paginate(20);
        return view('admin.satici-mesaj.index', compact('mesajlar'));
    }

    public function update(Request $request, $id)
    {
        $mesaj = SaticiMesaj::findOrFail($id);
        $mesaj->okundu = $request->boolean('okundu');
        $mesaj->save();
        return back()->with('success', 'Güncellendi.');
    }
}
