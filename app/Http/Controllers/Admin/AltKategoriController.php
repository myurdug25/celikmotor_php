<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AltKategori;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AltKategoriController extends Controller
{
    public function index()
    {
        $altKategoriler = AltKategori::with('kategori')->orderBy('ad')->paginate(20);
        return view('admin.alt-kategori.index', compact('altKategoriler'));
    }

    public function create()
    {
        $kategoriler = Kategori::orderBy('ad')->get();
        return view('admin.alt-kategori.create', compact('kategoriler'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategoriler,id',
            'slug' => 'nullable|string|max:100',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
        ]);
        $data['slug'] = $data['slug'] ?: Str::slug($data['ad']);
        $data['aktif'] = $request->has('aktif');
        AltKategori::create($data);
        return redirect()->route('admin.alt-kategori.index')->with('success', 'Alt kategori eklendi.');
    }

    public function edit($id)
    {
        $altKategori = AltKategori::findOrFail($id);
        $kategoriler = Kategori::orderBy('ad')->get();
        return view('admin.alt-kategori.edit', compact('altKategori', 'kategoriler'));
    }

    public function update(Request $request, $id)
    {
        $altKategori = AltKategori::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategoriler,id',
            'slug' => 'nullable|string|max:100',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        $altKategori->update($data);
        return redirect()->route('admin.alt-kategori.index')->with('success', 'Alt kategori güncellendi.');
    }

    public function destroy($id)
    {
        AltKategori::findOrFail($id)->delete();
        return redirect()->route('admin.alt-kategori.index')->with('success', 'Alt kategori silindi.');
    }
}
