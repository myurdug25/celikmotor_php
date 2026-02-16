<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Koleksiyon;
use App\Models\Urun;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KoleksiyonController extends Controller
{
    public function index()
    {
        $koleksiyonlar = Koleksiyon::withCount('urunler')->orderBy('ad')->paginate(20);
        return view('admin.koleksiyon.index', compact('koleksiyonlar'));
    }

    public function create()
    {
        return view('admin.koleksiyon.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['ad']);
        $data['aktif'] = $request->has('aktif');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/koleksiyonlar');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('resim')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('resim')->move($dir, $name);
            $data['resim'] = 'koleksiyonlar/' . $name;
        }
        $koleksiyon = Koleksiyon::create($data);
        $this->syncUrunler($koleksiyon, $request);
        return redirect()->route('admin.koleksiyon.index')->with('success', 'Koleksiyon eklendi.');
    }

    public function edit($id)
    {
        $koleksiyon = Koleksiyon::with('urunler')->findOrFail($id);
        $urunler = Urun::where('aktif', true)->orderBy('ad')->get();
        return view('admin.koleksiyon.edit', compact('koleksiyon', 'urunler'));
    }

    public function update(Request $request, $id)
    {
        $koleksiyon = Koleksiyon::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/koleksiyonlar');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('resim')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('resim')->move($dir, $name);
            $data['resim'] = 'koleksiyonlar/' . $name;
        }
        $koleksiyon->update($data);
        $this->syncUrunler($koleksiyon, $request);
        return redirect()->route('admin.koleksiyon.index')->with('success', 'Koleksiyon güncellendi.');
    }

    public function destroy($id)
    {
        Koleksiyon::findOrFail($id)->delete();
        return redirect()->route('admin.koleksiyon.index')->with('success', 'Koleksiyon silindi.');
    }

    private function syncUrunler(Koleksiyon $koleksiyon, Request $request)
    {
        $urunIds = $request->input('urunler', []);
        $sira = 0;
        $sync = [];
        foreach ($urunIds as $uid) {
            if ($uid) {
                $sync[$uid] = ['sira' => $sira++];
            }
        }
        $koleksiyon->urunler()->sync($sync);
    }
}
