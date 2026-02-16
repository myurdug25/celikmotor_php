<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Auth;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException && !$request->expectsJson()) {
            $data = $this->getBaseViewData();
            return response()->view('errors.404', $data, 404);
        }
        return parent::render($request, $e);
    }

    /** 404 sayfası base layout kullandığı için gerekli view verilerini sağlar */
    protected function getBaseViewData(): array
    {
        try {
            $siteAyari = \App\Models\SiteAyari::getAyar();
            $kategoriler = \App\Models\Kategori::where('aktif', true)->whereNull('ust_kategori_id')->orderBy('ad')->limit(6)->get();
            $navbarKategoriler = \App\Models\Kategori::where('aktif', true)->orderBy('ust_kategori_id')->orderBy('ad')->get();
            $sepetSayisi = 0;
            $favoriSayisi = 0;
            $userProfil = null;
            if (Auth::check()) {
                $sepet = \App\Models\Sepet::where('user_id', Auth::id())->first();
                $sepetSayisi = $sepet ? $sepet->toplam_urun_sayisi() : 0;
                $favoriSayisi = \App\Models\Favori::where('user_id', Auth::id())->count();
                $userProfil = \App\Models\KullaniciProfil::firstOrCreate(
                    ['user_id' => Auth::id()],
                    ['rol' => 'MUSTERI']
                );
            } else {
                $sessionKey = request()->session()?->getId();
                if ($sessionKey) {
                    $sepet = \App\Models\Sepet::where('session_key', $sessionKey)->first();
                    $sepetSayisi = $sepet ? $sepet->toplam_urun_sayisi() : 0;
                }
            }
            return [
                'site_ayari' => $siteAyari,
                'navbar_kategoriler' => $navbarKategoriler,
                'kategoriler' => $kategoriler,
                'sepet_sayisi' => $sepetSayisi,
                'favori_sayisi' => $favoriSayisi,
                'user_profil' => $userProfil,
            ];
        } catch (\Throwable $t) {
            return [
                'site_ayari' => null,
                'navbar_kategoriler' => collect(),
                'kategoriler' => collect(),
                'sepet_sayisi' => 0,
                'favori_sayisi' => 0,
                'user_profil' => null,
            ];
        }
    }
}
