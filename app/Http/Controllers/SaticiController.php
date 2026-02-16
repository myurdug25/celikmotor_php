<?php

namespace App\Http\Controllers;

use App\Models\SaticiBasvuru;
use App\Models\IptalIadeTalebi;
use App\Models\Siparis;
use App\Models\SiparisItem;
use App\Models\Urun;
use App\Models\Kategori;
use App\Models\AltKategori;
use App\Models\Marka;
use App\Models\Banka;
use App\Models\SaticiTaksitAyari;
use App\Models\KullaniciProfil;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SaticiController extends Controller
{
    public function panel()
    {
        $benimUrunler = Urun::where('satici_id', auth()->id());
        $sonUrunler = (clone $benimUrunler)->with('kategori')->orderByDesc('created_at')->limit(10)->get();
        $satisKalemleri = SiparisItem::whereHas('urun', fn ($q) => $q->where('satici_id', auth()->id()));
        $toplamSatilan = $satisKalemleri->sum('adet');
        $toplamCiro = $satisKalemleri->sum('toplam_fiyat');
        $siparisSayisi = $satisKalemleri->distinct('siparis_id')->count('siparis_id');
        return view('urunler.satici_paneli', [
            'title' => 'Satıcı Paneli',
            'son_urunler' => $sonUrunler,
            'urun_sayisi' => $benimUrunler->count(),
            'toplam_satilan_adet' => $toplamSatilan,
            'toplam_ciro' => $toplamCiro,
            'siparis_sayisi' => $siparisSayisi,
        ]);
    }

    public function satislarim()
    {
        $kalemler = SiparisItem::whereHas('urun', fn ($q) => $q->where('satici_id', auth()->id()))
            ->with(['siparis', 'urun'])->orderByDesc('siparis_id')->get();
        $toplamAdet = $kalemler->sum('adet');
        $toplamCiro = $kalemler->sum('toplam_fiyat');
        $urunBazinda = $kalemler->groupBy('urun_id')->map(fn ($g) => (object)['ad' => $g->first()->urun->ad ?? '-', 'slug' => $g->first()->urun->slug ?? '', 'adet' => $g->sum('adet'), 'tutar' => $g->sum('toplam_fiyat'), 'siparis_sayisi' => $g->pluck('siparis_id')->unique()->count()])->sortByDesc('adet');
        return view('urunler.satici_satislarim', ['title' => 'Satışlarım', 'kalemler' => $kalemler, 'toplam_adet' => $toplamAdet, 'toplam_ciro' => $toplamCiro, 'urun_bazinda' => $urunBazinda]);
    }

    public function siparisler()
    {
        $siparisler = Siparis::whereHas('urunler.urun', fn ($q) => $q->where('satici_id', auth()->id()))
            ->with(['urunler' => fn ($q) => $q->whereHas('urun', fn ($u) => $u->where('satici_id', auth()->id()))->with('urun')])
            ->orderByDesc('created_at')->get();
        $siparislerWithToplam = $siparisler->map(fn ($s) => (object)['siparis' => $s, 'benim_toplam' => $s->urunler->sum('toplam_fiyat')]);
        return view('urunler.satici_siparisler', ['siparisler_with_toplam' => $siparislerWithToplam]);
    }

    public function siparisDetay(Request $request, string $siparis_no)
    {
        $siparis = Siparis::where('siparis_no', $siparis_no)->firstOrFail();
        $benimKalemler = SiparisItem::where('siparis_id', $siparis->id)->whereHas('urun', fn ($q) => $q->where('satici_id', auth()->id()))->with('urun')->get();
        if ($benimKalemler->isEmpty()) {
            return redirect()->route('satici_siparisler')->with('error', 'Bu siparişte size ait ürün yok.');
        }
        if ($request->isMethod('post')) {
            if ($siparis->durum === 'IPTAL_BEKLEMEDE') {
                if ($request->boolean('iptal_onayla')) {
                    foreach ($benimKalemler as $item) {
                        $u = $item->urun;
                        if ($u) { $u->increment('stok_adedi', $item->adet); }
                    }
                    $siparis->update(['durum' => 'IPTAL']);
                    return redirect()->route('satici_siparis_detay', $siparis_no)->with('success', 'İptal onaylandı.');
                }
                if ($request->boolean('iptal_reddet')) {
                    $siparis->update(['durum' => 'BEKLEMEDE']);
                    return redirect()->route('satici_siparis_detay', $siparis_no)->with('success', 'İptal reddedildi.');
                }
            }
            if ($request->filled('kargo_takip_no')) {
                $siparis->update(['kargo_takip_no' => Str::limit($request->kargo_takip_no, 100)]);
            }
            foreach ($benimKalemler as $item) {
                $durum = $request->input('durum_' . $item->id);
                if (in_array($durum, ['BEKLEMEDE','HAZIRLANIYOR','KARGODA','TESLIM_EDILDI','IPTAL'])) {
                    $item->update(['satici_durum' => $durum]);
                }
                $not = $request->input('not_' . $item->id);
                if ($not !== null) {
                    $item->update(['satici_not' => Str::limit($not, 200)]);
                }
            }
            $this->siparisDurumGuncelle($siparis);
            return redirect()->route('satici_siparis_detay', $siparis_no)->with('success', 'Sipariş güncellendi.');
        }
        $durumChoices = SiparisItem::DURUM ?? ['BEKLEMEDE'=>'Beklemede','HAZIRLANIYOR'=>'Hazırlanıyor','KARGODA'=>'Kargoda','TESLIM_EDILDI'=>'Teslim Edildi','IPTAL'=>'İptal'];
        return view('urunler.satici_siparis_detay', ['siparis' => $siparis, 'benim_kalemler' => $benimKalemler, 'durum_choices' => $durumChoices]);
    }

    private function siparisDurumGuncelle(Siparis $siparis): void
    {
        if ($siparis->durum === 'IPTAL_BEKLEMEDE') return;
        $durumlar = $siparis->urunler->pluck('satici_durum')->filter()->values();
        if ($durumlar->isEmpty()) return;
        if ($durumlar->every(fn ($d) => $d === 'IPTAL')) {
            $siparis->update(['durum' => 'IPTAL']);
            return;
        }
        $sira = ['BEKLEMEDE'=>0,'HAZIRLANIYOR'=>1,'KARGODA'=>2,'TESLIM_EDILDI'=>3,'IPTAL'=>-1];
        $aktif = $durumlar->filter(fn ($d) => $d !== 'IPTAL');
        $enIleriDeger = $aktif->isEmpty() ? 0 : $aktif->map(fn ($d) => $sira[$d] ?? 0)->max();
        $yeni = collect($sira)->filter(fn ($v) => $v === $enIleriDeger)->keys()->first() ?: 'BEKLEMEDE';
        $siparis->update(['durum' => $yeni]);
    }

    public function urunEkle(Request $request)
    {
        $kategoriler = Kategori::orderBy('ad')->get();
        $markalar = Marka::where('aktif', true)->orderBy('ad')->get();
        if ($request->isMethod('post')) {
            $v = $request->validate([
                'ad' => 'required|string|max:200',
                'aciklama' => 'required|string',
                'kategori_id' => 'required|exists:kategoriler,id',
                'marka_id' => 'nullable|exists:markalar,id',
                'fiyat' => 'required|numeric|min:0',
                'eski_fiyat' => 'nullable|numeric|min:0',
                'stok_adedi' => 'required|integer|min:0',
                'kime_gore' => 'nullable|in:ERKEK,KADIN,UNISEX',
                'resim' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
            ]);
            $baseSlug = Str::slug($v['ad']);
            $v['slug'] = $baseSlug;
            while (Urun::where('slug', $v['slug'])->exists()) {
                $v['slug'] = $baseSlug . '-' . Str::random(5);
            }
            $v['satici_id'] = auth()->id();
            $v['aktif'] = $request->boolean('aktif');
            if ($request->hasFile('resim')) {
                $dir = public_path('images/urunler');
                if (!is_dir($dir)) { mkdir($dir, 0755, true); }
                $ext = $request->file('resim')->getClientOriginalExtension();
                $name = Str::slug($v['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
                $request->file('resim')->move($dir, $name);
                $v['resim'] = 'urunler/' . $name;
            }
            Urun::create($v);
            return redirect()->route('satici_paneli')->with('success', 'Ürün eklendi.');
        }
        return view('urunler.satici_urun_ekle', ['title' => 'Ürün Ekle', 'kategoriler' => $kategoriler, 'markalar' => $markalar]);
    }

    public function urunDuzenle(Request $request, $id)
    {
        $urun = Urun::where('satici_id', auth()->id())->findOrFail($id);
        $kategoriler = Kategori::orderBy('ad')->get();
        $altKategoriler = AltKategori::where('kategori_id', $urun->kategori_id)->orderBy('ad')->get();
        $markalar = Marka::where('aktif', true)->orderBy('ad')->get();
        if ($request->isMethod('post')) {
            $v = $request->validate([
                'ad' => 'required|string|max:200',
                'aciklama' => 'required|string',
                'kategori_id' => 'required|exists:kategoriler,id',
                'alt_kategori_id' => 'nullable|exists:alt_kategoriler,id',
                'marka_id' => 'nullable|exists:markalar,id',
                'fiyat' => 'required|numeric|min:0',
                'eski_fiyat' => 'nullable|numeric|min:0',
                'stok_adedi' => 'required|integer|min:0',
                'kime_gore' => 'nullable|in:ERKEK,KADIN,UNISEX',
                'resim' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
            ]);
            $baseSlug = Str::slug($v['ad']);
            $v['slug'] = $baseSlug;
            while (Urun::where('slug', $v['slug'])->where('id', '!=', $urun->id)->exists()) {
                $v['slug'] = $baseSlug . '-' . Str::random(5);
            }
            $v['aktif'] = $request->boolean('aktif');
            if ($request->hasFile('resim')) {
                $dir = public_path('images/urunler');
                if (!is_dir($dir)) { mkdir($dir, 0755, true); }
                $ext = $request->file('resim')->getClientOriginalExtension();
                $name = Str::slug($v['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
                $request->file('resim')->move($dir, $name);
                $v['resim'] = 'urunler/' . $name;
            } else {
                $v['resim'] = $urun->resim ?? '';
            }
            $urun->update($v);
            return redirect()->route('satici_paneli')->with('success', 'Ürün güncellendi.');
        }
        return view('urunler.satici_urun_duzenle', ['title' => 'Ürün Düzenle', 'urun' => $urun, 'kategoriler' => $kategoriler, 'alt_kategoriler' => $altKategoriler, 'markalar' => $markalar]);
    }

    public function urunSil($id)
    {
        Urun::where('satici_id', auth()->id())->findOrFail($id)->delete();
        return redirect()->route('satici_paneli')->with('success', 'Ürün silindi.');
    }

    public function taksitAyarlari(Request $request)
    {
        $bankalar = Banka::orderBy('sira')->orderBy('ad')->get();
        $ayarlar = SaticiTaksitAyari::where('satici_id', auth()->id())->with('banka')->orderBy('banka_id')->get();
        if ($request->isMethod('post')) {
            $bankaId = (int) $request->input('banka_id');
            $taksitSayisi = (int) $request->input('taksit_sayisi');
            $faiz = (float) str_replace(',', '.', $request->input('faiz_orani', '0'));
            if ($bankaId && $taksitSayisi >= 1 && $taksitSayisi <= 24) {
                $banka = Banka::find($bankaId);
                if ($banka) {
                    SaticiTaksitAyari::updateOrCreate(
                        ['satici_id' => auth()->id(), 'banka_id' => $bankaId, 'taksit_sayisi' => $taksitSayisi],
                        ['faiz_orani' => $faiz]
                    );
                    return back()->with('success', $banka->ad . ' ' . $taksitSayisi . ' taksit eklendi.');
                }
            }
            return back()->with('error', 'Banka ve taksit (1-24) seçin.');
        }
        return view('urunler.satici_taksit_ayarlari', ['title' => 'Taksit Ayarları', 'bankalar' => $bankalar, 'ayarlar' => $ayarlar]);
    }

    public function taksitAyariSil($id)
    {
        SaticiTaksitAyari::where('satici_id', auth()->id())->findOrFail($id)->delete();
        return redirect()->route('satici_taksit_ayarlari')->with('success', 'Taksit seçeneği kaldırıldı.');
    }

    public function basvuru(Request $request)
    {
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        if (in_array($profil->rol, ['SATICI', 'ADMIN'])) {
            return redirect()->route('satici_paneli')->with('info', 'Zaten satıcı hesabınız var.');
        }
        $bekleyen = SaticiBasvuru::where('user_id', auth()->id())->where('durum', 'BEKLEMEDE')->first();
        if ($bekleyen) {
            return redirect()->route('hesabim_anasayfa')->with('info', 'Başvurunuz incelemede.');
        }
        if ($request->isMethod('post')) {
            $aciklama = Str::limit($request->input('aciklama', ''), 2000);
            SaticiBasvuru::create(['user_id' => auth()->id(), 'durum' => 'BEKLEMEDE', 'aciklama' => $aciklama]);
            return redirect()->route('hesabim_anasayfa')->with('success', 'Başvurunuz alındı.');
        }
        return view('urunler.satici_basvuru', ['title' => 'Satıcı Başvurusu']);
    }

    public function basvuruPost(Request $request)
    {
        $this->basvuru($request);
        return redirect()->route('home');
    }

    public function iptalTalepleri(Request $request)
    {
        $talepler = IptalIadeTalebi::where('satici_id', auth()->id())
            ->with(['siparis', 'siparisItem.urun', 'musteri'])
            ->orderByRaw("CASE durum WHEN 'BEKLIYOR' THEN 0 WHEN 'INCELENIYOR' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->get();

        if ($request->isMethod('post')) {
            $id = (int) $request->input('talep_id');
            $durum = $request->input('durum');
            $saticiNot = $request->input('satici_not');

            $talep = IptalIadeTalebi::where('satici_id', auth()->id())->find($id);
            if ($talep && in_array($durum, [IptalIadeTalebi::DURUM_INCELENIYOR, IptalIadeTalebi::DURUM_ONAYLANDI, IptalIadeTalebi::DURUM_REDDEDILDI])) {
                $talep->update([
                    'durum' => $durum,
                    'satici_not' => $saticiNot !== null ? \Illuminate\Support\Str::limit($saticiNot, 500) : $talep->satici_not,
                ]);
                if ($durum === IptalIadeTalebi::DURUM_ONAYLANDI) {
                    $item = $talep->siparisItem;
                    $urun = $item->urun;
                    if ($urun) {
                        $urun->increment('stok_adedi', $item->adet);
                    }
                }
                return back()->with('success', 'Talep güncellendi.');
            }
            return back()->with('error', 'Geçersiz işlem.');
        }

        return view('urunler.satici_iptal_talepleri', ['talepler' => $talepler]);
    }
}
