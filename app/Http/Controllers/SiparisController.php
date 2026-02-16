<?php

namespace App\Http\Controllers;

use App\Models\Sepet;
use App\Models\Siparis;
use App\Models\SiparisItem;
use App\Models\KargoBilgisi;
use App\Models\OdemeSecenegi;
use App\Models\SaticiTaksitAyari;
use Illuminate\Http\Request;

class SiparisController extends Controller
{
    public function olustur(Request $request)
    {
        $sepet = auth()->check()
            ? Sepet::where('user_id', auth()->id())->with('itemler.urun')->first()
            : Sepet::where('session_key', $request->session()->getId())->with('itemler.urun')->first();
        
        if (!$sepet || $sepet->itemler->isEmpty()) {
            return redirect()->route('sepet')->with('error', 'Sepetiniz boş.');
        }
        $kargoBilgileri = KargoBilgisi::where('aktif', true)->get();
        $odemeSecenekleri = OdemeSecenegi::where('aktif', true)->orderBy('sira')->get();
        if ($kargoBilgileri->isEmpty()) {
            KargoBilgisi::firstOrCreate(['ad' => 'Standart Kargo'], [
                'ucretsiz_kargo_minimum_tutar' => 1500, 'kargo_ucreti' => 49.90,
                'tahmini_teslimat_suresi' => 3, 'aktif' => true,
            ]);
            $kargoBilgileri = KargoBilgisi::where('aktif', true)->get();
        }
        if ($odemeSecenekleri->isEmpty()) {
            OdemeSecenegi::firstOrCreate(['ad' => 'Kredi Kartı'], ['kart_gerekli' => true, 'aktif' => true, 'sira' => 1]);
            OdemeSecenegi::firstOrCreate(['ad' => 'Kapıda Ödeme'], ['kart_gerekli' => false, 'aktif' => true, 'sira' => 2]);
            $odemeSecenekleri = OdemeSecenegi::where('aktif', true)->orderBy('sira')->get();
        }

        $taksitSecenekleri = [1 => 'Tek Çekim'];
        $saticiIds = $sepet->itemler->pluck('urun.satici_id')->filter()->unique();
        $taksitler = SaticiTaksitAyari::whereIn('satici_id', $saticiIds)->with('banka')->get();
        foreach ($taksitler->pluck('taksit_sayisi')->unique()->sort()->values() as $t) {
            if ($t > 1) $taksitSecenekleri[$t] = $t . ' Taksit';
        }

        return view('urunler.siparis_olustur', compact('sepet', 'kargoBilgileri', 'odemeSecenekleri', 'taksitSecenekleri'));
    }

    public function olusturPost(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'soyad' => 'required|string|max:100',
            'email' => 'required|email',
            'telefon' => 'required|string|max:15',
            'adres' => 'required|string',
            'sehir' => 'required|string|max:50',
            'posta_kodu' => 'nullable|string|max:10',
            'kargo_bilgisi_id' => 'required|exists:kargo_bilgileri,id',
            'odeme_secenegi_id' => 'required|exists:odeme_secenekleri,id',
            'kart_sahibi_adi' => 'nullable|string|max:100',
            'kart_son_dort' => 'nullable|string|size:4',
            'taksit_sayisi' => 'nullable|integer|min:1|max:24',
        ]);

        $sepet = auth()->check()
            ? Sepet::where('user_id', auth()->id())->with('itemler.urun')->first()
            : Sepet::where('session_key', $request->session()->getId())->with('itemler.urun')->first();

        if (!$sepet || $sepet->itemler->isEmpty()) {
            return redirect()->route('sepet')->with('error', 'Sepetiniz boş.');
        }

        $toplamTutar = $sepet->toplamFiyat();
        $kargo = KargoBilgisi::find($data['kargo_bilgisi_id']);
        $kargoUcreti = ($kargo->ucretsiz_kargo_minimum_tutar > 0 && $toplamTutar >= $kargo->ucretsiz_kargo_minimum_tutar)
            ? 0 : $kargo->kargo_ucreti;
        $genelToplam = $toplamTutar + $kargoUcreti;

        $odemeSecenegi = OdemeSecenegi::find($data['odeme_secenegi_id']);
        $kartSahibi = ($odemeSecenegi && $odemeSecenegi->kart_gerekli) ? ($data['kart_sahibi_adi'] ?? null) : null;
        $kartSonDort = ($odemeSecenegi && $odemeSecenegi->kart_gerekli) ? ($data['kart_son_dort'] ?? null) : null;

        $siparis = Siparis::create([
            'user_id' => auth()->id(),
            'ad' => $data['ad'],
            'soyad' => $data['soyad'],
            'email' => $data['email'],
            'telefon' => $data['telefon'],
            'adres' => $data['adres'],
            'sehir' => $data['sehir'],
            'posta_kodu' => $data['posta_kodu'] ?? '',
            'kargo_bilgisi_id' => $data['kargo_bilgisi_id'],
            'odeme_secenegi_id' => $data['odeme_secenegi_id'],
            'kart_sahibi_adi' => $kartSahibi,
            'kart_son_dort' => $kartSonDort,
            'toplam_tutar' => $genelToplam,
            'kargo_ucreti' => $kargoUcreti,
            'indirim_tutari' => 0,
            'durum' => 'BEKLEMEDE',
        ]);

        foreach ($sepet->itemler as $item) {
            SiparisItem::create([
                'siparis_id' => $siparis->id,
                'urun_id' => $item->urun_id,
                'adet' => $item->adet,
                'beden' => $item->beden ?? '',
                'birim_fiyat' => $item->urun->fiyat,
                'toplam_fiyat' => $item->urun->fiyat * $item->adet,
            ]);
        }

        $sepet->itemler()->delete();
        return redirect()->route('siparis_detay', $siparis->siparis_no)->with('success', 'Siparişiniz oluşturuldu.');
    }

    public function detay(string $siparis_no)
    {
        $siparis = Siparis::where('siparis_no', $siparis_no)->with('urunler.urun')->firstOrFail();
        if ($siparis->user_id && auth()->id() && $siparis->user_id !== auth()->id()) {
            abort(403);
        }
        return view('urunler.siparis_detay', ['siparis' => $siparis]);
    }

    public function siparislerim()
    {
        $siparisler = Siparis::where('user_id', auth()->id())->orderByDesc('created_at')->get();
        return view('urunler.siparislerim', ['siparisler' => $siparisler]);
    }

    public function iptal(Request $request, string $siparis_no)
    {
        $siparis = Siparis::where('siparis_no', $siparis_no)->where('user_id', auth()->id())->firstOrFail();
        if ($siparis->durum === 'BEKLEMEDE') {
            $siparis->durum = 'IPTAL';
            $siparis->save();
            return back()->with('success', 'Sipariş iptal edildi.');
        }
        return back()->with('error', 'Bu sipariş iptal edilemez.');
    }
}
