<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;
use App\Models\Sepet;
use App\Models\Favori;
use App\Models\Kategori;
use App\Models\SiteAyari;
use App\Models\KullaniciProfil;
use Symfony\Component\HttpFoundation\Response;

class ShareViewData
{
    public function handle(Request $request, Closure $next): Response
    {
        $sepetSayisi = 0;
        $favoriSayisi = 0;
        $kategoriler = collect();
        $navbarKategoriler = collect();
        $siteAyari = null;
        $userProfil = null;

        try {
            if (Auth::check()) {
                $sepet = Sepet::where('user_id', Auth::id())->first();
                if ($sepet) {
                    $sepetSayisi = $sepet->toplam_urun_sayisi();
                }
                $favoriSayisi = Favori::where('user_id', Auth::id())->count();
            } else {
                $sessionKey = $request->session()->getId();
                if ($sessionKey) {
                    $sepet = Sepet::where('session_key', $sessionKey)->first();
                    if ($sepet) {
                        $sepetSayisi = $sepet->toplam_urun_sayisi();
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('ShareViewData sepet/favori hatası: ' . $e->getMessage());
        }

        try {
            $siteAyari = SiteAyari::getAyar();
        } catch (\Throwable $e) {
            Log::warning('ShareViewData site_ayari hatası: ' . $e->getMessage());
        }

        try {
            $kategoriler = Kategori::where('aktif', true)
                ->whereNull('ust_kategori_id')
                ->orderBy('ad')
                ->get();
            $navbarKategoriler = $kategoriler;
        } catch (\Throwable $e) {
            Log::warning('ShareViewData kategoriler hatası: ' . $e->getMessage());
        }

        try {
            if (Auth::check()) {
                $userProfil = KullaniciProfil::firstOrCreate(
                    ['user_id' => Auth::id()],
                    ['rol' => 'MUSTERI']
                );
            }
        } catch (\Throwable $e) {
            Log::warning('ShareViewData user_profil hatası: ' . $e->getMessage());
        }

        View::share([
            'sepet_sayisi' => $sepetSayisi,
            'favori_sayisi' => $favoriSayisi,
            'kategoriler' => $kategoriler,
            'navbar_kategoriler' => $navbarKategoriler,
            'site_ayari' => $siteAyari,
            'user_profil' => $userProfil,
        ]);

        return $next($request);
    }
}
