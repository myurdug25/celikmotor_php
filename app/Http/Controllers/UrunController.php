<?php

namespace App\Http\Controllers;

use App\Models\Urun;
use App\Models\Kategori;
use App\Models\AltKategori;
use App\Models\Marka;
use App\Models\Koleksiyon;
use App\Models\Favori;
use App\Models\Yorum;
use App\Models\UrunHataBildirimi;
use App\Models\MusteridenSaticiyaMesaj;
use App\Models\GecmisUrun;
use App\Models\KargoBilgisi;
use App\Models\OdemeSecenegi;
use App\Models\UrunTaksitAyari;
use App\Models\SaticiTaksitAyari;
use App\Models\UrunBeden;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UrunController extends Controller
{
    public function urunListesi(Request $request)
    {
        $query = Urun::where('aktif', true)->with(['kategori', 'marka']);
        $arama = Str::limit(trim($request->get('q', '')), 100);
        if ($arama) {
            $query->where(function ($q) use ($arama) {
                $q->where('ad', 'like', "%{$arama}%")
                    ->orWhere('aciklama', 'like', "%{$arama}%")
                    ->orWhereHas('marka', fn ($q) => $q->where('ad', 'like', "%{$arama}%"))
                    ->orWhereHas('kategori', fn ($q) => $q->where('ad', 'like', "%{$arama}%"));
            });
        }
        $kategoriId = $request->get('kategori');
        if ($kategoriId && ctype_digit((string)$kategoriId)) {
            $kid = (int)$kategoriId;
            $altIds = Kategori::where('ust_kategori_id', $kid)->where('aktif', true)->pluck('id')->toArray();
            $query->whereIn('kategori_id', array_merge([$kid], $altIds));
        }
        $markaIds = array_filter(array_map('intval', (array) $request->input('marka', [])));
        if ($markaIds) {
            $query->whereIn('marka_id', $markaIds);
        }
        if ($request->get('indirimli') == '1') {
            $query->where('indirimli', true);
        }
        $saticiId = $request->get('satici');
        if ($saticiId && ctype_digit((string)$saticiId)) {
            $query->where('satici_id', (int)$saticiId);
        }
        $bedenSec = trim($request->get('beden', ''));
        if ($bedenSec) {
            $query->whereHas('bedenler', fn ($q) => $q->where('beden', $bedenSec)->where('stok_adedi', '>', 0));
        }
        $kimeGoreSec = strtoupper(trim($request->get('kime_gore', '')));
        if ($kimeGoreSec && in_array($kimeGoreSec, array_keys(Urun::KIME_GORE))) {
            $query->where('kime_gore', $kimeGoreSec);
        }
        $minFiyat = $request->get('min_fiyat');
        $maxFiyat = $request->get('max_fiyat');
        if ($minFiyat !== null && $minFiyat !== '' && is_numeric($minFiyat)) {
            $query->where('fiyat', '>=', (float)$minFiyat);
        }
        if ($maxFiyat !== null && $maxFiyat !== '' && is_numeric($maxFiyat)) {
            $query->where('fiyat', '<=', (float)$maxFiyat);
        }
        $siralama = $request->get('siralama', '');
        match ($siralama) {
            'indirim_azalan' => $query->orderByRaw('(CASE WHEN eski_fiyat > 0 THEN (eski_fiyat - fiyat) ELSE 0 END) DESC'),
            'fiyat_artan' => $query->orderBy('fiyat'),
            'fiyat_azalan' => $query->orderByDesc('fiyat'),
            'isim_artan' => $query->orderBy('ad'),
            'isim_azalan' => $query->orderByDesc('ad'),
            'yeni' => $query->orderByDesc('created_at'),
            'stoktakiler' => $query->where(function ($q) {
                $q->where('stok_adedi', '>', 0)
                    ->orWhereHas('bedenler', fn ($b) => $b->where('stok_adedi', '>', 0));
            }),
            default => $query->orderByDesc('created_at'),
        };
        $urunler = $query->paginate(24)->withQueryString();
        $ustKategoriler = Kategori::where('aktif', true)->whereNull('ust_kategori_id')->orderBy('ad')->get();
        $markalarSidebar = Marka::whereHas('urunler', fn ($q) => $q->where('aktif', true))->withCount('urunler')->having('urunler_count', '>', 0)->orderBy('ad')->get();
        $saticilarSidebar = User::whereHas('saticiUrunleri', fn ($q) => $q->where('aktif', true))->withCount('saticiUrunleri')->having('satici_urunleri_count', '>', 0)->orderBy('name')->get();
        $bedenStokSayilari = UrunBeden::where('stok_adedi', '>', 0)->whereHas('urun', fn ($q) => $q->where('aktif', true))
            ->selectRaw('beden, COUNT(DISTINCT urun_id) as urun_sayisi')->groupBy('beden')->pluck('urun_sayisi', 'beden');
        $bedenlerSidebar = collect(UrunBeden::BEDEN_CHOICES)->map(fn ($b) => ['beden' => $b, 'label' => $b, 'urun_sayisi' => $bedenStokSayilari->get($b, 0)])->values();
        $kimeGoreBaseQuery = Urun::where('aktif', true);
        if ($arama) {
            $kimeGoreBaseQuery->where(function ($q) use ($arama) {
                $q->where('ad', 'like', "%{$arama}%")->orWhere('aciklama', 'like', "%{$arama}%")
                    ->orWhereHas('marka', fn ($q) => $q->where('ad', 'like', "%{$arama}%"))
                    ->orWhereHas('kategori', fn ($q) => $q->where('ad', 'like', "%{$arama}%"));
            });
        }
        if ($kategoriId && ctype_digit((string)$kategoriId)) {
            $kid = (int)$kategoriId;
            $altIds = Kategori::where('ust_kategori_id', $kid)->where('aktif', true)->pluck('id')->toArray();
            $kimeGoreBaseQuery->whereIn('kategori_id', array_merge([$kid], $altIds));
        }
        if ($markaIds) $kimeGoreBaseQuery->whereIn('marka_id', $markaIds);
        if ($saticiId && ctype_digit((string)$saticiId)) $kimeGoreBaseQuery->where('satici_id', (int)$saticiId);
        if ($bedenSec) $kimeGoreBaseQuery->whereHas('bedenler', fn ($q) => $q->where('beden', $bedenSec)->where('stok_adedi', '>', 0));
        if ($minFiyat !== null && $minFiyat !== '' && is_numeric($minFiyat)) $kimeGoreBaseQuery->where('fiyat', '>=', (float)$minFiyat);
        if ($maxFiyat !== null && $maxFiyat !== '' && is_numeric($maxFiyat)) $kimeGoreBaseQuery->where('fiyat', '<=', (float)$maxFiyat);
        $kimeGoreSayilari = $kimeGoreBaseQuery->whereNotNull('kime_gore')->selectRaw('kime_gore, COUNT(*) as cnt')->groupBy('kime_gore')->pluck('cnt', 'kime_gore');
        $kimeGoreSidebar = collect(Urun::KIME_GORE)->map(fn ($l, $v) => ['value' => $v, 'label' => $l, 'urun_sayisi' => $kimeGoreSayilari->get($v, 0)])->values();
        $fiyatAgg = Urun::where('aktif', true)->selectRaw('MIN(fiyat) as min_f, MAX(fiyat) as max_f')->first();
        $fiyatMinGlobal = (float)($fiyatAgg->min_f ?? 0);
        $fiyatMaxGlobal = (float)($fiyatAgg->max_f ?? 100000);
        $seciliKategoriId = $kategoriId && ctype_digit((string)$kategoriId) ? (int)$kategoriId : null;
        $seciliKategori = $seciliKategoriId ? Kategori::find($seciliKategoriId) : null;
        $seciliSaticiId = $saticiId && ctype_digit((string)$saticiId) ? (int)$saticiId : null;
        return view('urunler.urun_listesi', [
            'urunler' => $urunler,
            'ust_kategoriler' => $ustKategoriler,
            'markalar_sidebar' => $markalarSidebar,
            'saticilar_sidebar' => $saticilarSidebar,
            'bedenler_sidebar' => $bedenlerSidebar,
            'kime_gore_sidebar' => $kimeGoreSidebar,
            'siralama' => $siralama,
            'arama' => $arama ?? '',
            'min_fiyat' => $minFiyat ?? '',
            'max_fiyat' => $maxFiyat ?? '',
            'fiyat_min_global' => $fiyatMinGlobal,
            'fiyat_max_global' => $fiyatMaxGlobal,
            'secili_markalar' => array_map('strval', $markaIds),
            'secili_kategori_id' => $seciliKategoriId,
            'secili_kategori' => $seciliKategori,
            'secili_satici_id' => $seciliSaticiId,
            'secili_beden' => $bedenSec,
            'secili_kime_gore' => $kimeGoreSec ?: null,
            'title' => $request->get('indirimli') == '1' ? 'İndirimdekiler' : ($seciliKategori ? $seciliKategori->ad : 'Tüm Ürünler'),
        ]);
    }

    public function urunDetay(Request $request, string $slug)
    {
        $urun = Urun::where('slug', $slug)->where('aktif', true)->with(['kategori', 'marka', 'resimler', 'ozellikler', 'bedenler'])->firstOrFail();
        
        $benzerUrunler = Urun::where('aktif', true)->where(function ($q) use ($urun) {
            $q->where('kategori_id', $urun->kategori_id)->orWhere('marka_id', $urun->marka_id);
        })->where('id', '!=', $urun->id)->limit(8)->get();
        
        $favoriMi = false;
        if (Auth::check()) {
            $favoriMi = Favori::where('user_id', Auth::id())->where('urun_id', $urun->id)->exists();
            GecmisUrun::updateOrCreate(
                ['user_id' => Auth::id(), 'urun_id' => $urun->id],
                ['user_id' => Auth::id(), 'urun_id' => $urun->id]
            );
        }
        
        $kargoBilgileri = KargoBilgisi::where('aktif', true)->first();
        $odemeSecenekleri = OdemeSecenegi::where('aktif', true)->orderBy('sira')->get();
        $stoktaBedenler = $urun->bedenler()->where('stok_adedi', '>', 0)->orderBy('beden')->get();
        $tumYorumlar = Yorum::where('urun_id', $urun->id)->orderByDesc('created_at')->get();
        $breadcrumbs = [['label' => 'Anasayfa', 'url' => route('home')]];
        $chain = [];
        $k = $urun->kategori;
        while ($k) {
            $chain[] = $k;
            $k = $k->ustKategori;
        }
        foreach (array_reverse($chain) as $kat) {
            $breadcrumbs[] = ['label' => $kat->ad, 'url' => route('kategori_detay', $kat->slug)];
        }
        $breadcrumbs[] = ['label' => $urun->ad, 'url' => null];
        
        return view('urunler.urun_detay', compact(
            'urun', 'benzerUrunler', 'favoriMi', 'kargoBilgileri', 'odemeSecenekleri',
            'stoktaBedenler', 'tumYorumlar', 'breadcrumbs'
        ));
    }

    public function kategoriListesi()
    {
        $kategoriler = Kategori::where('aktif', true)->whereNull('ust_kategori_id')->orderBy('ad')->get();
        return view('urunler.kategori_listesi', ['kategoriler' => $kategoriler]);
    }

    public function kategoriDetay(Request $request, string $slug)
    {
        $kategori = Kategori::where('slug', $slug)->where('aktif', true)->firstOrFail();
        $altIds = $kategori->altKategoriler()->where('aktif', true)->pluck('id')->toArray();
        $kategoriIds = array_merge([$kategori->id], $altIds);
        $query = Urun::where('aktif', true)->whereIn('kategori_id', $kategoriIds);
        $altKategoriSlug = trim($request->get('alt_kategori', ''));
        if ($altKategoriSlug && strlen($altKategoriSlug) <= 100) {
            $query->whereHas('altKategori', fn ($q) => $q->where('slug', $altKategoriSlug)->where('kategori_id', $kategori->id)->where('aktif', true));
        }
        $minFiyat = $request->get('min_fiyat');
        $maxFiyat = $request->get('max_fiyat');
        if ($minFiyat !== null && $minFiyat !== '' && is_numeric($minFiyat)) $query->where('fiyat', '>=', (float)$minFiyat);
        if ($maxFiyat !== null && $maxFiyat !== '' && is_numeric($maxFiyat)) $query->where('fiyat', '<=', (float)$maxFiyat);
        $markaIds = array_filter(array_map('intval', (array) $request->input('marka', [])));
        if ($markaIds) $query->whereIn('marka_id', $markaIds);
        $bedenSec = trim($request->get('beden', ''));
        if ($bedenSec) $query->whereHas('bedenler', fn ($q) => $q->where('beden', $bedenSec)->where('stok_adedi', '>', 0));
        $kimeGoreSec = strtoupper(trim($request->get('kime_gore', '')));
        if ($kimeGoreSec && in_array($kimeGoreSec, array_keys(Urun::KIME_GORE))) $query->where('kime_gore', $kimeGoreSec);
        $siralama = $request->get('siralama', '');
        match ($siralama) {
            'indirim_azalan' => $query->orderByRaw('(CASE WHEN eski_fiyat > 0 THEN (eski_fiyat - fiyat) ELSE 0 END) DESC'),
            'fiyat_artan' => $query->orderBy('fiyat'),
            'fiyat_azalan' => $query->orderByDesc('fiyat'),
            'isim_artan' => $query->orderBy('ad'),
            'isim_azalan' => $query->orderByDesc('ad'),
            'stoktakiler' => $query->where(function ($q) {
                $q->where('stok_adedi', '>', 0)->orWhereHas('bedenler', fn ($b) => $b->where('stok_adedi', '>', 0));
            })->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at'),
        };
        $urunler = $query->paginate(24)->withQueryString();
        $fiyatAgg = Urun::where('aktif', true)->whereIn('kategori_id', $kategoriIds)->selectRaw('MIN(fiyat) as min_f, MAX(fiyat) as max_f')->first();
        $fiyatMinGlobal = (float)($fiyatAgg->min_f ?? 0);
        $fiyatMaxGlobal = (float)($fiyatAgg->max_f ?? 100000);
        $markalarSidebar = Marka::whereHas('urunler', fn ($q) => $q->whereIn('kategori_id', $kategoriIds)->where('aktif', true))->withCount(['urunler' => fn ($q) => $q->whereIn('kategori_id', $kategoriIds)->where('aktif', true)])->having('urunler_count', '>', 0)->orderBy('ad')->get();
        $ustKategoriler = Kategori::where('aktif', true)->whereNull('ust_kategori_id')->orderBy('ad')->get();
        $altKategoriler = $kategori->altKategorileri()->where('aktif', true)->orderBy('ad')->get();
        $bedenStokSayilari = UrunBeden::where('stok_adedi', '>', 0)->whereHas('urun', fn ($q) => $q->where('aktif', true)->whereIn('kategori_id', $kategoriIds))->selectRaw('beden, COUNT(DISTINCT urun_id) as urun_sayisi')->groupBy('beden')->pluck('urun_sayisi', 'beden');
        $bedenlerSidebar = collect(UrunBeden::BEDEN_CHOICES)->map(fn ($b) => ['beden' => $b, 'label' => $b, 'urun_sayisi' => $bedenStokSayilari->get($b, 0)])->values();
        $kimeGoreBaseQuery = Urun::where('aktif', true)->whereIn('kategori_id', $kategoriIds);
        if ($minFiyat !== null && $minFiyat !== '' && is_numeric($minFiyat)) $kimeGoreBaseQuery->where('fiyat', '>=', (float)$minFiyat);
        if ($maxFiyat !== null && $maxFiyat !== '' && is_numeric($maxFiyat)) $kimeGoreBaseQuery->where('fiyat', '<=', (float)$maxFiyat);
        if ($markaIds) $kimeGoreBaseQuery->whereIn('marka_id', $markaIds);
        if ($altKategoriSlug) $kimeGoreBaseQuery->whereHas('altKategori', fn ($q) => $q->where('slug', $altKategoriSlug)->where('kategori_id', $kategori->id)->where('aktif', true));
        if ($bedenSec) $kimeGoreBaseQuery->whereHas('bedenler', fn ($q) => $q->where('beden', $bedenSec)->where('stok_adedi', '>', 0));
        $kimeGoreSayilari = $kimeGoreBaseQuery->whereNotNull('kime_gore')->selectRaw('kime_gore, COUNT(*) as cnt')->groupBy('kime_gore')->pluck('cnt', 'kime_gore');
        $kimeGoreSidebar = collect(Urun::KIME_GORE)->map(fn ($l, $v) => ['value' => $v, 'label' => $l, 'urun_sayisi' => $kimeGoreSayilari->get($v, 0)])->values();
        return view('urunler.kategori_detay', [
            'kategori' => $kategori,
            'urunler' => $urunler,
            'markalar_sidebar' => $markalarSidebar,
            'ust_kategoriler' => $ustKategoriler,
            'alt_kategoriler' => $altKategoriler,
            'bedenler_sidebar' => $bedenlerSidebar,
            'kime_gore_sidebar' => $kimeGoreSidebar,
            'siralama' => $siralama,
            'min_fiyat' => $minFiyat ?? '',
            'max_fiyat' => $maxFiyat ?? '',
            'fiyat_min_global' => $fiyatMinGlobal,
            'fiyat_max_global' => $fiyatMaxGlobal,
            'secili_markalar' => array_map('strval', $markaIds),
            'secili_beden' => $bedenSec,
            'secili_kime_gore' => $kimeGoreSec ?: null,
        ]);
    }

    public function altKategoriDetay(Request $request, string $slug)
    {
        $altKategori = AltKategori::where('slug', $slug)->where('aktif', true)->firstOrFail();
        $urunler = Urun::where('aktif', true)->where('alt_kategori_id', $altKategori->id)->orderByDesc('created_at')->paginate(24);
        return view('urunler.kategori_detay', [
            'kategori' => $altKategori->kategori,
            'urunler' => $urunler,
            'alt_kategori' => $altKategori,
        ]);
    }

    public function kategoriVeAltKategoriler()
    {
        $kategoriler = Kategori::where('aktif', true)->whereNull('ust_kategori_id')->with('altKategorileri')->orderBy('ad')->get();
        return view('urunler.kategori_ve_alt_kategoriler', ['kategoriler' => $kategoriler]);
    }

    public function markaListesi()
    {
        $markalar = Marka::where('aktif', true)->get();
        return view('urunler.marka_listesi', ['markalar' => $markalar]);
    }

    public function markaDetay(int $id)
    {
        $marka = Marka::findOrFail($id);
        $urunler = Urun::where('aktif', true)->where('marka_id', $marka->id)->orderByDesc('created_at')->paginate(24);
        return view('urunler.marka_detay', ['marka' => $marka, 'urunler' => $urunler]);
    }

    public function indirimUrunleri(Request $request)
    {
        return redirect()->route('urun_listesi', array_merge($request->query(), ['indirimli' => 1]));
    }

    public function koleksiyonDetay(string $slug)
    {
        $koleksiyon = Koleksiyon::where('slug', $slug)->where('aktif', true)->firstOrFail();
        $urunler = $koleksiyon->urunler()->where('urunler.aktif', true)->paginate(24);
        return view('urunler.koleksiyon_detay', ['koleksiyon' => $koleksiyon, 'urunler' => $urunler]);
    }

    public function arama(Request $request)
    {
        $q = $request->get('q', '');
        $urunler = collect();
        if (strlen($q) >= 2) {
            $urunler = Urun::where('aktif', true)->where(function ($query) use ($q) {
                $query->where('ad', 'like', "%{$q}%")->orWhere('aciklama', 'like', "%{$q}%");
            })->paginate(24);
        }
        return view('urunler.arama', ['urunler' => $urunler, 'arama' => $q]);
    }

    public function favoriler()
    {
        if (!Auth::check()) {
            return view('urunler.favoriler', ['urunler' => collect()]);
        }
        $urunler = Auth::user()->favoriler()->where('urunler.aktif', true)->paginate(24);
        return view('urunler.favoriler', ['urunler' => $urunler]);
    }

    public function favoriEkle(Request $request, int $urun_id)
    {
        if (!Auth::check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Giriş yapmalısınız', 'redirect' => route('kullanici_giris')]);
            }
            return redirect()->route('kullanici_giris')->with('next', $request->url());
        }
        Favori::firstOrCreate(['user_id' => Auth::id(), 'urun_id' => $urun_id]);
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Favorilere eklendi']);
        }
        return back()->with('success', 'Favorilere eklendi.');
    }

    public function favoriSil(Request $request, int $urun_id)
    {
        if (!Auth::check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Giriş yapmalısınız']);
            }
            return redirect()->route('kullanici_giris');
        }
        Favori::where('user_id', Auth::id())->where('urun_id', $urun_id)->delete();
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Favorilerden kaldırıldı']);
        }
        return back()->with('success', 'Favorilerden kaldırıldı.');
    }

    public function yorumEkle(Request $request, int $urun_id)
    {
        $urun = Urun::findOrFail($urun_id);
        $request->validate(['baslik' => 'required|string|max:200', 'icerik' => 'required|string', 'puan' => 'required|integer|between:1,5']);
        Yorum::create([
            'urun_id' => $urun_id,
            'isim' => auth()->user()->name ?: auth()->user()->username,
            'email' => auth()->user()->email,
            'baslik' => $request->baslik,
            'icerik' => $request->icerik,
            'puan' => $request->puan,
            'onaylandi' => false,
        ]);
        return redirect()->route('urun_detay', $urun->slug)->with('success', 'Yorumunuz alındı. Onaylandıktan sonra yayınlanacaktır.')->withFragment('yorumlar');
    }

    public function saticiyaMesaj(Request $request, int $urun_id)
    {
        $urun = Urun::with('satici')->findOrFail($urun_id);
        if (!$urun->satici) return back()->with('error', 'Bu ürün için satıcı bilgisi bulunmuyor.');
        $mesaj = $request->validate(['mesaj' => 'required|string|max:2000'])['mesaj'];
        MusteridenSaticiyaMesaj::create([
            'user_id' => auth()->id(),
            'satici_id' => $urun->satici_id,
            'urun_id' => $urun_id,
            'mesaj' => $mesaj,
        ]);
        return redirect()->route('urun_detay', $urun->slug)->with('success', 'Mesajınız satıcıya iletildi.')->withFragment('saticiya-mesaj');
    }

    public function hataBildirimi(Request $request, int $urun_id)
    {
        $urun = Urun::findOrFail($urun_id);
        $secimler = implode(',', array_filter($request->only(['aciklama_yetersiz', 'bilgi_hatasi', 'resim_sorunu', 'teknik_sorun', 'fiyat_hatali', 'fiyat_pahali'])));
        $notlar = $request->input('notlar', '');
        if (!$secimler && !$notlar) return back()->with('info', 'Lütfen en az bir seçenek işaretleyin veya not yazın.');
        UrunHataBildirimi::create(['urun_id' => $urun_id, 'secimler' => $secimler, 'notlar' => $notlar]);
        return redirect()->route('urun_detay', $urun->slug)->with('success', 'Geri bildiriminiz alındı.')->withFragment('oneriler');
    }

    public function chatbotApi(Request $request)
    {
        if ($request->method() !== 'POST') {
            return response()->json(['reply' => 'Merhaba! Nasıl yardımcı olabilirim?', 'link' => null, 'link_text' => null]);
        }
        $mesaj = $request->input('message') ?: $request->input('mesaj') ?: '';
        $sonuc = $this->chatbotCevap($mesaj);
        if ($sonuc['link']) {
            $sonuc['link'] = url($sonuc['link']);
        }
        return response()->json($sonuc);
    }

    private function chatbotCevap(?string $mesaj): array
    {
        $t = mb_strtolower(trim($mesaj ?? ''));
        if ($t === '') {
            return ['reply' => 'Merhaba! Size nasıl yardımcı olabilirim? Ürünler, sipariş, iade, kargo veya satıcı olmak hakkında soru sorabilirsiniz.', 'link' => null, 'link_text' => null];
        }
        $kelimeler = ['merhaba','selam','günaydın','iyi günler','hey','hi','ürün','urun','katalog','ne var','fiyat','liste','kategori','marka','ara','satıcı','satici','satış','satis','bayi','iade','geri ver','iptal','değişim','degisim','cayma','kargo','teslimat','ne zaman','süre','sure','gönderi','gonderi','iletişim','iletisim','destek','yardım','yardim','sorun','şikayet','sikayet','telefon','mail','e-posta','sipariş','siparis','takip','nerede','giriş','giris','kayıt','kayit','şifre','sifre','üye','uye','sss','sık sorulan','sik sorulan','soru','nasıl','nasil','nedir'];
        foreach ($kelimeler as $w) {
            if (str_contains($t, $w)) break;
        }
        if (str_contains($t, 'merhaba') || str_contains($t, 'selam') || str_contains($t, 'hey') || str_contains($t, 'hi')) {
            return ['reply' => 'Merhaba! Çelik Motor Aksesuar yardım botu. Ürünler, iade, kargo, satıcı veya iletişim hakkında sorabilirsiniz.', 'link' => null, 'link_text' => null];
        }
        if (preg_match('/ürün|urun|katalog|fiyat|liste|kategori|marka|ara/', $t)) {
            return ['reply' => 'Tüm ürünlerimizi inceleyebilir veya arama yapabilirsiniz.', 'link' => route('urun_listesi'), 'link_text' => 'Ürünlere git'];
        }
        if (preg_match('/satıcı|satici|satış|satis|bayi/', $t)) {
            return ['reply' => 'Satıcı olmak için başvuru yapabilirsiniz. Detay için iletişime geçin.', 'link' => route('iletisim'), 'link_text' => 'İletişim'];
        }
        if (preg_match('/iade|iptal|değişim|degisim|cayma/', $t)) {
            return ['reply' => 'İade ve değişim koşullarımız Teslimat ve İade sayfasında.', 'link' => route('teslimat_iade'), 'link_text' => 'Teslimat ve İade'];
        }
        if (preg_match('/kargo|teslimat|süre|sure|gönderi|gonderi/', $t)) {
            return ['reply' => 'Siparişler 1-3 iş günü içinde kargoya verilir. 1500 TL üzeri ücretsiz kargo.', 'link' => route('teslimat_iade'), 'link_text' => 'Teslimat ve İade'];
        }
        if (preg_match('/iletişim|iletisim|destek|yardım|yardim|sorun|şikayet|sikayet|telefon|mail|e-posta/', $t)) {
            return ['reply' => 'İletişim sayfamızdan bize ulaşabilirsiniz.', 'link' => route('iletisim'), 'link_text' => 'İletişim'];
        }
        if (preg_match('/sipariş|siparis|takip|nerede/', $t)) {
            return ['reply' => 'Siparişlerinizi Hesabım > Siparişlerim sayfasından takip edebilirsiniz.', 'link' => route('kullanici_giris'), 'link_text' => 'Giriş yap'];
        }
        if (preg_match('/giriş|giris|kayıt|kayit|şifre|sifre|üye|uye/', $t)) {
            return ['reply' => 'Üye girişi veya yeni kayıt için aşağıdaki linki kullanın.', 'link' => route('kullanici_giris'), 'link_text' => 'Giriş / Üye ol'];
        }
        if (preg_match('/sss|sık sorulan|sik sorulan|soru|nasıl|nasil|nedir/', $t)) {
            return ['reply' => 'SSS sayfamızda sık sorulan soruların cevapları var.', 'link' => route('sss'), 'link_text' => 'SSS'];
        }
        return ['reply' => 'Anlamadım. Ürünler, sipariş, iade, kargo, satıcı veya iletişim hakkında sorabilirsiniz.', 'link' => route('sss'), 'link_text' => 'SSS'];
    }
}
