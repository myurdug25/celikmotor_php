<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Urun;
use App\Models\Kategori;
use App\Models\AltKategori;
use App\Models\Marka;
use App\Models\User;
use App\Models\UrunBeden;
use App\Models\UrunResmi;
use App\Models\UrunOzellik;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UrunController extends Controller
{
    public function index(Request $request)
    {
        $query = Urun::with(['kategori', 'marka', 'satici']);
        if ($request->filled('ara')) {
            $q = $request->ara;
            $query->where(function ($qry) use ($q) {
                $qry->where('ad', 'like', "%{$q}%")->orWhere('aciklama', 'like', "%{$q}%");
            });
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('marka_id')) {
            $query->where('marka_id', $request->marka_id);
        }
        $urunler = $query->orderByDesc('id')->paginate(20);
        $kategoriler = Kategori::orderBy('ad')->get();
        $markalar = Marka::orderBy('ad')->get();
        return view('admin.urun.index', compact('urunler', 'kategoriler', 'markalar'));
    }

    public function create()
    {
        $kategoriler = Kategori::orderBy('ad')->get();
        $altKategoriler = AltKategori::with('kategori')->orderBy('ad')->get();
        $markalar = Marka::where('aktif', true)->orderBy('ad')->get();
        $saticilar = User::whereHas('profil', fn($q) => $q->where('rol', 'SATICI'))->orderBy('name')->get();
        return view('admin.urun.create', compact('kategoriler', 'altKategoriler', 'markalar', 'saticilar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'kisa_aciklama' => 'nullable|string|max:300',
            'aciklama' => 'required|string',
            'kategori_id' => 'required|exists:kategoriler,id',
            'alt_kategori_id' => 'nullable|exists:alt_kategoriler,id',
            'marka_id' => 'nullable|exists:markalar,id',
            'satici_id' => 'nullable|exists:users,id',
            'fiyat' => 'required|numeric|min:0',
            'eski_fiyat' => 'nullable|numeric|min:0',
            'stok_adedi' => 'required|integer|min:0',
            'kime_gore' => 'nullable|in:ERKEK,KADIN,UNISEX',
            'resim' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
        ]);
        $baseSlug = $data['slug'] ?? Str::slug($data['ad']);
        $data['slug'] = $baseSlug;
        while (Urun::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $baseSlug . '-' . Str::random(5);
        }
        $data['aktif'] = $request->has('aktif');
        $data['onerilen'] = $request->has('onerilen');
        $data['yeni_urun'] = $request->has('yeni_urun');
        $data['indirimli'] = $request->has('indirimli');
        if (!$data['satici_id'] && auth()->user()) {
            $data['satici_id'] = auth()->id();
        }
        if ($request->hasFile('resim')) {
            $dir = public_path('images/urunler');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('resim')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('resim')->move($dir, $name);
            $data['resim'] = 'urunler/' . $name;
        }
        $urun = Urun::create($data);
        $this->syncBedenler($urun, $request);
        $this->syncOzellikler($urun, $request);
        return redirect()->route('admin.urun.index')->with('success', 'Ürün eklendi.');
    }

    public function edit($id)
    {
        $urun = Urun::with(['bedenler', 'ozellikler', 'resimler'])->findOrFail($id);
        $kategoriler = Kategori::orderBy('ad')->get();
        $altKategoriler = AltKategori::where('kategori_id', $urun->kategori_id)->orderBy('ad')->get();
        $markalar = Marka::where('aktif', true)->orderBy('ad')->get();
        $saticilar = User::whereHas('profil', fn($q) => $q->where('rol', 'SATICI'))->orderBy('name')->get();
        return view('admin.urun.edit', compact('urun', 'kategoriler', 'altKategoriler', 'markalar', 'saticilar'));
    }

    public function update(Request $request, $id)
    {
        $urun = Urun::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'kisa_aciklama' => 'nullable|string|max:300',
            'aciklama' => 'required|string',
            'kategori_id' => 'required|exists:kategoriler,id',
            'alt_kategori_id' => 'nullable|exists:alt_kategoriler,id',
            'marka_id' => 'nullable|exists:markalar,id',
            'satici_id' => 'nullable|exists:users,id',
            'fiyat' => 'required|numeric|min:0',
            'eski_fiyat' => 'nullable|numeric|min:0',
            'stok_adedi' => 'required|integer|min:0',
            'kime_gore' => 'nullable|in:ERKEK,KADIN,UNISEX',
            'resim' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
        ]);
        $baseSlug = $data['slug'] ?? Str::slug($data['ad']);
        $data['slug'] = $baseSlug;
        while (Urun::where('slug', $data['slug'])->where('id', '!=', $id)->exists()) {
            $data['slug'] = $baseSlug . '-' . Str::random(5);
        }
        $data['aktif'] = $request->has('aktif');
        $data['onerilen'] = $request->has('onerilen');
        $data['yeni_urun'] = $request->has('yeni_urun');
        $data['indirimli'] = $request->has('indirimli');
        if ($request->hasFile('resim')) {
            $dir = public_path('images/urunler');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('resim')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('resim')->move($dir, $name);
            $data['resim'] = 'urunler/' . $name;
        } else {
            $data['resim'] = $urun->resim ?? '';
        }
        $urun->update($data);
        $this->syncBedenler($urun, $request);
        $this->syncOzellikler($urun, $request);
        return redirect()->route('admin.urun.index')->with('success', 'Ürün güncellendi.');
    }

    public function destroy($id)
    {
        Urun::findOrFail($id)->delete();
        return redirect()->route('admin.urun.index')->with('success', 'Ürün silindi.');
    }

    private function syncBedenler(Urun $urun, Request $request)
    {
        $bedenler = $request->input('bedenler', []);
        $stoklar = $request->input('beden_stok', []);
        $mevcut = $urun->bedenler->pluck('id')->toArray();
        $yeniIds = [];
        foreach ($bedenler as $i => $beden) {
            if (empty(trim($beden ?? ''))) continue;
            $stok = (int) ($stoklar[$i] ?? 0);
            $b = $urun->bedenler()->updateOrCreate(
                ['beden' => trim($beden)],
                ['stok_adedi' => $stok]
            );
            $yeniIds[] = $b->id;
        }
        $urun->bedenler()->whereNotIn('id', $yeniIds)->delete();
    }

    private function syncOzellikler(Urun $urun, Request $request)
    {
        $adi = $request->input('ozellik_adi', []);
        $deger = $request->input('ozellik_degeri', []);
        $urun->ozellikler()->delete();
        foreach ($adi as $i => $a) {
            if (empty(trim($a ?? ''))) continue;
            $urun->ozellikler()->create([
                'ozellik_adi' => trim($a),
                'ozellik_degeri' => $deger[$i] ?? '',
                'sira' => $i,
            ]);
        }
    }
}
