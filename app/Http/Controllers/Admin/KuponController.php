<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IndirimKuponu;
use Illuminate\Http\Request;

class KuponController extends Controller
{
    public function index()
    {
        $kuponlar = IndirimKuponu::orderByDesc('id')->paginate(20);
        return view('admin.kupon.index', compact('kuponlar'));
    }

    public function create()
    {
        return view('admin.kupon.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kod' => 'required|string|max:20|unique:indirim_kuponlari,kod',
            'aciklama' => 'nullable|string|max:200',
            'indirim_turu' => 'required|in:YUZDE,TUTAR',
            'indirim_degeri' => 'required|numeric|min:0',
            'minimum_tutar' => 'nullable|numeric|min:0',
            'baslangic_tarihi' => 'required|date',
            'bitis_tarihi' => 'required|date|after_or_equal:baslangic_tarihi',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        $data['kod'] = strtoupper($data['kod']);
        IndirimKuponu::create($data);
        return redirect()->route('admin.kupon.index')->with('success', 'Kupon eklendi.');
    }

    public function edit($id)
    {
        $kupon = IndirimKuponu::findOrFail($id);
        return view('admin.kupon.edit', compact('kupon'));
    }

    public function update(Request $request, $id)
    {
        $kupon = IndirimKuponu::findOrFail($id);
        $data = $request->validate([
            'kod' => 'required|string|max:20|unique:indirim_kuponlari,kod,' . $id,
            'aciklama' => 'nullable|string|max:200',
            'indirim_turu' => 'required|in:YUZDE,TUTAR',
            'indirim_degeri' => 'required|numeric|min:0',
            'minimum_tutar' => 'nullable|numeric|min:0',
            'baslangic_tarihi' => 'required|date',
            'bitis_tarihi' => 'required|date|after_or_equal:baslangic_tarihi',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        $data['kod'] = strtoupper($data['kod']);
        $kupon->update($data);
        return redirect()->route('admin.kupon.index')->with('success', 'Kupon güncellendi.');
    }

    public function destroy($id)
    {
        IndirimKuponu::findOrFail($id)->delete();
        return redirect()->route('admin.kupon.index')->with('success', 'Kupon silindi.');
    }
}
