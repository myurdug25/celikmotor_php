<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('kullanici_giris')->with('next', $request->url());
        }
        $user = Auth::user();
        $isAdmin = $user->is_staff ?? false;
        if (!$isAdmin) {
            $profil = \App\Models\KullaniciProfil::where('user_id', $user->id)->first();
            if (($profil->rol ?? '') !== 'ADMIN') {
                return redirect('/')->with('error', 'Admin paneline erişim yetkiniz yok.');
            }
        }
        return $next($request);
    }
}
