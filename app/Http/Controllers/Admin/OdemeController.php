<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OdemeSecenegi;
use Illuminate\Http\Request;

class OdemeController extends Controller
{
    public function index()
    {
        $odemeler = OdemeSecenegi::orderBy('sira')->orderBy('id')->paginate(20);
        return view('admin.odeme.index', compact('odemeler'));
    }

    public function create()
    {
        return view('admin.odeme.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'aciklama' => 'nullable|string',
            'ikon' => 'nullable|string|max:100',
            'sira' => 'nullable|integer',
            'kart_gerekli' => 'boolean',
            'aktif' => 'boolean',
        ]);
        $data['kart_gerekli'] = $request->has('kart_gerekli');
        $data['aktif'] = $request->has('aktif');
        OdemeSecenegi::create($data);
        return redirect()->route('admin.odeme.index')->with('success', 'Ödeme seçeneği eklendi.');
    }

    public function edit($id)
    {
        $odeme = OdemeSecenegi::findOrFail($id);
        return view('admin.odeme.edit', compact('odeme'));
    }

    public function update(Request $request, $id)
    {
        $odeme = OdemeSecenegi::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'aciklama' => 'nullable|string',
            'ikon' => 'nullable|string|max:100',
            'sira' => 'nullable|integer',
            'kart_gerekli' => 'boolean',
            'aktif' => 'boolean',
        ]);
        $data['kart_gerekli'] = $request->has('kart_gerekli');
        $data['aktif'] = $request->has('aktif');
        $odeme->update($data);
        return redirect()->route('admin.odeme.index')->with('success', 'Ödeme seçeneği güncellendi.');
    }

    public function destroy($id)
    {
        OdemeSecenegi::findOrFail($id)->delete();
        return redirect()->route('admin.odeme.index')->with('success', 'Ödeme seçeneği silindi.');
    }
}
