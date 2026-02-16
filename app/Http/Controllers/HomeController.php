<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Kategori;
use App\Models\SiteAyari;
use App\Mail\IletisimMesaji;
use App\Models\Urun;
use App\Models\Koleksiyon;
use App\Models\Banner;
use App\Models\Marka;

class HomeController extends Controller
{
    public function index()
    {
        $kategorilerGrid = Kategori::where('aktif', true)->where('anasayfada_goster', true)
            ->orderBy('anasayfa_sira')->orderBy('ad')->limit(12)->get();
        
        $kasklarKategori = Kategori::where('aktif', true)
            ->where(function ($q) {
                $q->where('ad', 'like', '%kask%')->orWhere('slug', 'like', '%kask%');
            })->first();
        $kasklarUrunler = $kasklarKategori ? Urun::where('aktif', true)->where('kategori_id', $kasklarKategori->id)->limit(10)->get() : collect();
        
        $montlarKategori = Kategori::where('aktif', true)
            ->where(function ($q) {
                $q->where('ad', 'like', '%mont%')->orWhere('slug', 'like', '%mont%');
            })->first();
        $montlarUrunler = $montlarKategori ? Urun::where('aktif', true)->where('kategori_id', $montlarKategori->id)->limit(10)->get() : collect();
        
        $cantalarKategori = Kategori::where('aktif', true)
            ->where(function ($q) {
                $q->where('ad', 'like', '%çanta%')->orWhere('ad', 'like', '%canta%')->orWhere('slug', 'like', '%canta%');
            })->first();
        $cantalarUrunler = $cantalarKategori ? Urun::where('aktif', true)->where('kategori_id', $cantalarKategori->id)->limit(10)->get() : collect();
        
        $oneCikanUrunler = Urun::where('aktif', true)->where('onerilen', true)->limit(8)->get();
        $yeniUrunler = Urun::where('aktif', true)->where('yeni_urun', true)->limit(8)->get();
        $indirimliUrunler = Urun::where('aktif', true)->where('indirimli', true)->limit(8)->get();
        $koleksiyonlar = Koleksiyon::where('aktif', true)->limit(3)->get();
        
        $bannerlar = Banner::where('aktif', true)->where('sayfa_turu', 'ANA')->orderBy('sira')->get();
        if ($bannerlar->isEmpty()) {
            $bannerlar = collect([
                (object)['use_gradient' => true, 'gradient' => 'linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 45%, rgba(185,28,28,0.4) 100%)', 'baslik' => 'Çelik Motor Aksesuar', 'aciklama' => 'Motosiklet & ATV Yedek Parça ve Aksesuar', 'buton_metni' => 'Alışverişe Başla', 'buton_url' => route('urun_listesi')],
                (object)['use_gradient' => true, 'gradient' => 'linear-gradient(135deg, #1a1a1a 0%, rgba(185,28,28,0.35) 50%, #0d0d0d 100%)', 'baslik' => 'Kaliteli Ürün, Hızlı Teslimat', 'aciklama' => 'Geniş ürün yelpazesi ile yanınızdayız', 'buton_metni' => 'Ürünleri İncele', 'buton_url' => route('urun_listesi')],
            ]);
        }
        
        $markalar = Marka::where('aktif', true)->limit(12)->get();
        
        return view('home', compact(
            'kategorilerGrid', 'kasklarKategori', 'kasklarUrunler', 'montlarKategori', 'montlarUrunler',
            'cantalarKategori', 'cantalarUrunler', 'oneCikanUrunler', 'yeniUrunler', 'indirimliUrunler',
            'koleksiyonlar', 'bannerlar', 'markalar'
        ));
    }

    public function hakkimizda()
    {
        return view('static.hakkimizda', ['title' => 'Hakkımızda']);
    }

    public function iletisim(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'adi' => 'required|string|max:100',
                'email' => 'required|email',
                'konu' => 'required|string|max:200',
                'mesaj' => 'required|string|max:5000',
            ]);
            $adi = $validated['adi'];
            $email = $validated['email'];
            $konu = $validated['konu'];
            $mesaj = $validated['mesaj'];

            $siteAyar = SiteAyari::getAyar();
            $aliciEmail = $siteAyar->email ?? config('mail.from.address', 'info@example.com');

            try {
                Mail::to($aliciEmail)->send(new IletisimMesaji($adi, $email, $konu, $mesaj));
            } catch (\Throwable $e) {
                \Log::error('İletişim formu e-posta hatası: ' . $e->getMessage());
            }

            return redirect()->route('iletisim')->with('success', 'Mesajınız alındı. En kısa sürede size dönüş yapacağız.');
        }
        return view('static.iletisim', ['title' => 'İletişim']);
    }

    public function iletisimPost(Request $request)
    {
        return $this->iletisim($request);
    }

    public function teslimatIade()
    {
        return view('static.teslimat_iade', ['title' => 'Teslimat ve İade']);
    }

    public function sss()
    {
        return view('static.sss', ['title' => 'Sık Sorulan Sorular']);
    }

    public function gizlilik()
    {
        return view('static.gizlilik', ['title' => 'Gizlilik Politikası']);
    }

    public function satisSozlesmesi()
    {
        return view('static.satis_sozlesmesi', ['title' => 'Müşteri Satış Sözleşmesi']);
    }

    public function robotsTxt()
    {
        return response("User-agent: *\nAllow: /", 200, ['Content-Type' => 'text/plain']);
    }
}
