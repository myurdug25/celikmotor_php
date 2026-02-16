<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\KullaniciProfil;

class SaticiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('kullanici_giris')->with('next', $request->url());
        }

        $profil = KullaniciProfil::where('user_id', Auth::id())->first();
        $rol = $profil?->rol ?? 'MUSTERI';
        $isStaff = Auth::user()->is_staff ?? false;

        if (in_array($rol, ['SATICI', 'ADMIN']) || $isStaff) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Bu sayfaya erişim yetkiniz yok.');
    }
}
