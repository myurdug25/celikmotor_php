<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoriler = Kategori::with('ustKategori')->orderBy('ad')->paginate(20);
        return view('admin.kategori.index', compact('kategoriler'));
    }

    public function create()
    {
        $ustKategoriler = Kategori::whereNull('ust_kategori_id')->orderBy('ad')->get();
        return view('admin.kategori.create', compact('ustKategoriler'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'ust_kategori_id' => 'nullable|exists:kategoriler,id',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
            'anasayfada_goster' => 'boolean',
            'anasayfa_sira' => 'nullable|integer',
        ]);
        $data['slug'] = $data['slug'] ?: Str::slug($data['ad']);
        $data['aktif'] = $request->has('aktif');
        $data['anasayfada_goster'] = $request->has('anasayfada_goster');
        $data['navbar_goster'] = $request->has('navbar_goster');
        $data['footer_goster'] = $request->has('footer_goster');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/kategoriler');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = $request->file('resim')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('resim')->move($dir, $name);
            $data['resim'] = 'kategoriler/' . $name;
        }
        Kategori::create($data);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori eklendi.');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        $ustKategoriler = Kategori::whereNull('ust_kategori_id')->where('id', '!=', $id)->orderBy('ad')->get();
        return view('admin.kategori.edit', compact('kategori', 'ustKategoriler'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'ust_kategori_id' => 'nullable|exists:kategoriler,id',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
            'anasayfada_goster' => 'boolean',
            'anasayfa_sira' => 'nullable|integer',
        ]);
        $data['aktif'] = $request->has('aktif');
        $data['anasayfada_goster'] = $request->has('anasayfada_goster');
        $data['navbar_goster'] = $request->has('navbar_goster');
        $data['footer_goster'] = $request->has('footer_goster');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/kategoriler');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = $request->file('resim')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('resim')->move($dir, $name);
            $data['resim'] = 'kategoriler/' . $name;
        }
        $kategori->update($data);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori güncellendi.');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori silindi.');
    }
}
