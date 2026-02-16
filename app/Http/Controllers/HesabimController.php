<?php

namespace App\Http\Controllers;

use App\Models\KullaniciProfil;
use App\Models\KullaniciAdres;
use App\Models\KayitliKart;
use App\Models\SaticiMesaj;
use App\Models\IndirimKuponu;
use App\Models\KullaniciKuponKullanimi;
use App\Models\GecmisUrun;
use App\Models\Siparis;
use App\Models\Favori;
use App\Models\TelefonDogrulamaKodu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HesabimController extends Controller
{
    public function anasayfa()
    {
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        $siparis_sayisi = Siparis::where('user_id', auth()->id())->count();
        $son_siparisler = Siparis::where('user_id', auth()->id())->orderByDesc('created_at')->limit(3)->get();
        $adres_sayisi = KullaniciAdres::where('user_id', auth()->id())->count();
        $favori_sayisi = Favori::where('user_id', auth()->id())->count();
        return view('urunler.hesabim.anasayfa', compact('profil', 'siparis_sayisi', 'son_siparisler', 'adres_sayisi', 'favori_sayisi'));
    }

    public function bilgilerim(Request $request)
    {
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        if ($request->isMethod('post')) {
            if ($request->input('form_type') === 'telefon') {
                $telefon = $this->telefonNormalize($request->input('telefon', ''));
                if (strlen($telefon) < 10) {
                    return back()->with('error', 'Geçerli bir telefon numarası girin (en az 10 rakam).');
                }
                $varMi = KullaniciProfil::where('user_id', '!=', auth()->id())->whereNotNull('telefon')
                    ->get()->contains(fn ($p) => $this->telefonNormalize($p->telefon) === $telefon);
                if ($varMi) {
                    return back()->with('error', 'Bu telefon başka bir hesapta kayıtlı.');
                }
                $profil->telefon = substr($request->input('telefon', ''), 0, 15);
                $profil->save();
                return back()->with('success', 'Telefon kaydedildi.');
            }
            $user = auth()->user();
            $user->name = trim($request->input('first_name', '') . ' ' . $request->input('last_name', ''));
            $user->save();
            return back()->with('success', 'Bilgileriniz güncellendi.');
        }
        return view('urunler.hesabim.bilgilerim', compact('profil'));
    }

    public function telefonKodGonder(Request $request)
    {
        $telefon = preg_replace('/\D/', '', $request->input('telefon', ''));
        if (strlen($telefon) < 10) {
            return response()->json(['success' => false, 'message' => 'Geçerli bir telefon girin.'], 400);
        }
        $son = TelefonDogrulamaKodu::where('user_id', auth()->id())
            ->where('telefon', $telefon)
            ->where('created_at', '>=', now()->subSeconds(60))
            ->first();
        if ($son) {
            return response()->json(['success' => false, 'message' => '1 dakika sonra tekrar deneyin.'], 400);
        }
        $kod = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        TelefonDogrulamaKodu::create(['user_id' => auth()->id(), 'telefon' => $telefon, 'kod' => $kod]);
        return response()->json([
            'success' => true,
            'message' => 'Kod gönderildi.',
            'dev_kod' => config('app.debug') ? $kod : null,
        ]);
    }

    public function telefonDogrula(Request $request)
    {
        $telefon = $request->input('telefon', '');
        $kod = substr($request->input('kod', ''), 0, 6);
        $kayit = TelefonDogrulamaKodu::where('user_id', auth()->id())
            ->where('telefon', $telefon)->where('kod', $kod)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->first();
        if (!$kayit) {
            return response()->json(['success' => false, 'message' => 'Geçersiz veya süresi dolmuş kod.'], 400);
        }
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        $profil->telefon = $telefon;
        $profil->save();
        $kayit->delete();
        return response()->json(['success' => true, 'message' => 'Telefon kaydedildi.']);
    }

    public function adresler()
    {
        $adresler = KullaniciAdres::where('user_id', auth()->id())->get();
        return view('urunler.hesabim.adresler', compact('adresler'));
    }

    public function adresEkle(Request $request)
    {
        if ($request->isMethod('post')) {
            $v = Validator::make($request->all(), [
                'baslik' => 'required|string|max:50',
                'ad_soyad' => 'required|string|max:120',
                'telefon' => 'required|string|max:20',
                'il' => 'required|string|max:50',
                'ilce' => 'required|string|max:50',
                'adres' => 'required|string|max:500',
                'posta_kodu' => 'nullable|string|max:10',
            ]);
            if ($v->fails()) return back()->withErrors($v)->withInput();
            KullaniciAdres::create([
                'user_id' => auth()->id(),
                'baslik' => $request->baslik,
                'ad_soyad' => $request->ad_soyad,
                'telefon' => $request->telefon,
                'il' => $request->il,
                'ilce' => $request->ilce,
                'adres' => $request->adres,
                'posta_kodu' => $request->posta_kodu,
                'varsayilan' => $request->boolean('varsayilan'),
            ]);
            return redirect()->route('hesabim_adresler')->with('success', 'Adres eklendi.');
        }
        return view('urunler.hesabim.adres_ekle');
    }

    public function adresDuzenle(Request $request, $id)
    {
        $adres = KullaniciAdres::where('user_id', auth()->id())->findOrFail($id);
        if ($request->isMethod('post')) {
            $v = Validator::make($request->all(), [
                'baslik' => 'required|string|max:50',
                'ad_soyad' => 'required|string|max:120',
                'telefon' => 'required|string|max:20',
                'il' => 'required|string|max:50',
                'ilce' => 'required|string|max:50',
                'adres' => 'required|string|max:500',
                'posta_kodu' => 'nullable|string|max:10',
            ]);
            if ($v->fails()) return back()->withErrors($v)->withInput();
            $adres->update([
                'baslik' => $request->baslik,
                'ad_soyad' => $request->ad_soyad,
                'telefon' => $request->telefon,
                'il' => $request->il,
                'ilce' => $request->ilce,
                'adres' => $request->adres,
                'posta_kodu' => $request->posta_kodu,
                'varsayilan' => $request->boolean('varsayilan'),
            ]);
            return redirect()->route('hesabim_adresler')->with('success', 'Adres güncellendi.');
        }
        return view('urunler.hesabim.adres_duzenle', compact('adres'));
    }

    public function adresSil($id)
    {
        KullaniciAdres::where('user_id', auth()->id())->findOrFail($id)->delete();
        return redirect()->route('hesabim_adresler')->with('success', 'Adres silindi.');
    }

    public function kartlar()
    {
        $kartlar = KayitliKart::where('user_id', auth()->id())->get();
        return view('urunler.hesabim.kartlar', compact('kartlar'));
    }

    public function kartEkle(Request $request)
    {
        if ($request->isMethod('post')) {
            $numara = preg_replace('/\D/', '', $request->input('kart_numarasi', ''));
            $sonDort = strlen($numara) >= 4 ? substr($numara, -4) : '';
            $v = Validator::make($request->all(), [
                'kart_adi' => 'required|string|max:50',
                'kart_uzerindeki_isim' => 'nullable|string|max:100',
            ]);
            if ($v->fails()) return back()->withErrors($v)->withInput();
            if (strlen($sonDort) !== 4 || !ctype_digit($sonDort)) {
                return back()->with('error', 'Geçerli kart numarası girin (en az 4 rakam).')->withInput();
            }
            $cvv = preg_replace('/\D/', '', $request->input('cvv', ''));
            if (strlen($cvv) < 3 || strlen($cvv) > 4) {
                return back()->with('error', 'CVV 3 veya 4 rakam olmalıdır.')->withInput();
            }
            KayitliKart::create([
                'user_id' => auth()->id(),
                'kart_uzerindeki_isim' => $request->kart_uzerindeki_isim,
                'kart_adi' => $request->kart_adi,
                'son_dort' => $sonDort,
                'kart_tipi' => in_array($request->kart_tipi, array_keys(KayitliKart::KART_TIPI)) ? $request->kart_tipi : 'DIGER',
                'varsayilan' => $request->boolean('varsayilan'),
            ]);
            return redirect()->route('hesabim_kartlar')->with('success', 'Kart kaydedildi.');
        }
        return view('urunler.hesabim.kart_ekle');
    }

    public function kartSil($id)
    {
        KayitliKart::where('user_id', auth()->id())->findOrFail($id)->delete();
        return redirect()->route('hesabim_kartlar')->with('success', 'Kart silindi.');
    }

    public function epostaDegistir(Request $request)
    {
        if ($request->isMethod('post')) {
            $email = filter_var(trim($request->input('yeni_email', '')), FILTER_SANITIZE_EMAIL);
            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return back()->with('error', 'Geçerli e-posta girin.');
            }
            if (!Hash::check($request->input('sifre', ''), auth()->user()->password)) {
                return back()->with('error', 'Şifreniz hatalı.');
            }
            auth()->user()->update(['email' => $email]);
            return back()->with('success', 'E-posta güncellendi.');
        }
        return view('urunler.hesabim.eposta_degistir');
    }

    public function sifreDegistir(Request $request)
    {
        if ($request->isMethod('post')) {
            $v = Validator::make($request->all(), [
                'mevcut_sifre' => 'required',
                'yeni_sifre' => 'required|string|min:8|confirmed',
            ]);
            if ($v->fails()) return back()->withErrors($v);
            if (!Hash::check($request->mevcut_sifre, auth()->user()->password)) {
                return back()->with('error', 'Mevcut şifreniz hatalı.');
            }
            auth()->user()->update(['password' => Hash::make($request->yeni_sifre)]);
            return back()->with('success', 'Şifreniz değiştirildi. Tekrar giriş yapın.');
        }
        return view('urunler.hesabim.sifre_degistir');
    }

    public function kvkk(Request $request)
    {
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        if ($request->isMethod('post')) {
            $profil->kvkk_onay = $request->boolean('kvkk_onay');
            $profil->kvkk_onay_tarihi = $profil->kvkk_onay ? now() : null;
            $profil->save();
            return back()->with('success', 'Tercih kaydedildi.');
        }
        return view('urunler.hesabim.kvkk', compact('profil'));
    }

    public function bildirimler(Request $request)
    {
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        if ($request->isMethod('post')) {
            $profil->bildirim_eposta = $request->boolean('bildirim_eposta');
            $profil->bildirim_sms = $request->boolean('bildirim_sms');
            $profil->kampanya_eposta = $request->boolean('kampanya_eposta');
            $profil->save();
            return back()->with('success', 'Bildirim tercihleri güncellendi.');
        }
        return view('urunler.hesabim.bildirimler', compact('profil'));
    }

    public function kuponlar()
    {
        $kullanilabilir = IndirimKuponu::where('aktif', true)
            ->where('baslangic_tarihi', '<=', now())
            ->where('bitis_tarihi', '>=', now())
            ->orderByDesc('bitis_tarihi')
            ->get();
        $kullanilan = KullaniciKuponKullanimi::where('user_id', auth()->id())
            ->with(['kupon', 'siparis'])
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();
        return view('urunler.hesabim.kuponlar', compact('kullanilabilir', 'kullanilan'));
    }

    public function mesajlar(Request $request)
    {
        if ($request->isMethod('post') && $request->filled('okundu_id')) {
            $m = SaticiMesaj::where('user_id', auth()->id())->find($request->okundu_id);
            if ($m) { $m->okundu = true; $m->save(); }
            return redirect()->route('hesabim_mesajlar');
        }
        $mesajlar = SaticiMesaj::where('user_id', auth()->id())->orderByDesc('created_at')->get();
        return view('urunler.hesabim.mesajlar', compact('mesajlar'));
    }

    public function mesajOkundu($id)
    {
        $m = SaticiMesaj::where('user_id', auth()->id())->findOrFail($id);
        $m->okundu = true;
        $m->save();
        return redirect()->route('hesabim_mesajlar');
    }

    public function gecmis()
    {
        $gecmis = GecmisUrun::where('user_id', auth()->id())
            ->with('urun')
            ->orderByDesc('baktigi_tarih')
            ->limit(30)
            ->get();
        return view('urunler.hesabim.gecmis', compact('gecmis'));
    }

    public function dil(Request $request)
    {
        $profil = KullaniciProfil::firstOrCreate(['user_id' => auth()->id()], ['rol' => 'MUSTERI']);
        if ($request->isMethod('post')) {
            $dil = in_array($request->dil, ['tr', 'en']) ? $request->dil : 'tr';
            $profil->dil = $dil;
            $profil->save();
            return back()->with('success', 'Dil tercihi kaydedildi.');
        }
        return view('urunler.hesabim.dil', compact('profil'));
    }

    private function telefonNormalize(string $tel): string
    {
        return preg_replace('/\D/', '', $tel);
    }
}
