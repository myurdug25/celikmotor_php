<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KargoBilgisi;
use Illuminate\Http\Request;

class KargoController extends Controller
{
    public function index()
    {
        $kargolar = KargoBilgisi::orderBy('ad')->paginate(20);
        return view('admin.kargo.index', compact('kargolar'));
    }

    public function create()
    {
        return view('admin.kargo.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'aciklama' => 'nullable|string',
            'ucretsiz_kargo_minimum_tutar' => 'nullable|numeric|min:0',
            'kargo_ucreti' => 'required|numeric|min:0',
            'tahmini_teslimat_suresi' => 'nullable|string|max:100',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        KargoBilgisi::create($data);
        return redirect()->route('admin.kargo.index')->with('success', 'Kargo bilgisi eklendi.');
    }

    public function edit($id)
    {
        $kargo = KargoBilgisi::findOrFail($id);
        return view('admin.kargo.edit', compact('kargo'));
    }

    public function update(Request $request, $id)
    {
        $kargo = KargoBilgisi::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'aciklama' => 'nullable|string',
            'ucretsiz_kargo_minimum_tutar' => 'nullable|numeric|min:0',
            'kargo_ucreti' => 'required|numeric|min:0',
            'tahmini_teslimat_suresi' => 'nullable|string|max:100',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        $kargo->update($data);
        return redirect()->route('admin.kargo.index')->with('success', 'Kargo bilgisi güncellendi.');
    }

    public function destroy($id)
    {
        KargoBilgisi::findOrFail($id)->delete();
        return redirect()->route('admin.kargo.index')->with('success', 'Kargo bilgisi silindi.');
    }
}
