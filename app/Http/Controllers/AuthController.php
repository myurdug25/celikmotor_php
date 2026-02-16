<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\KullaniciProfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function giris()
    {
        return view('urunler.giris', ['title' => 'Giriş Yap']);
    }

    public function girisPost(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ], [
            'username.required' => 'Kullanıcı adı veya e-posta gerekli.',
            'password.required' => 'Şifre gerekli.',
        ]);

        $user = User::where('username', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->boolean('remember_me', true));
            $request->session()->regenerate();
            return redirect()->intended($request->input('next', route('home')));
        }

        return back()->withErrors(['username' => 'Kullanıcı adı veya şifre hatalı.'])->withInput();
    }

    public function cikis(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function kayit()
    {
        return view('urunler.kayit', ['title' => 'Kayıt Ol']);
    }

    public function kayitPost(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:150|unique:users,username',
            'first_name' => 'nullable|string|max:150',
            'last_name' => 'nullable|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'rol' => 'in:MUSTERI,SATICI',
        ], [
            'username.unique' => 'Bu kullanıcı adı zaten kullanılıyor.',
            'email.unique' => 'Bu e-posta adresi zaten kayıtlı.',
        ]);

        $user = User::create([
            'username' => $data['username'],
            'name' => trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        KullaniciProfil::create([
            'user_id' => $user->id,
            'rol' => $data['rol'] ?? 'MUSTERI',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended($request->input('next', route('home')))->with('success', 'Hesabınız oluşturuldu. Hoş geldiniz.');
    }

    public function epostaDogrula(string $token)
    {
        $epostaToken = \App\Models\EpostaDogrulamaToken::where('token', $token)->first();
        if ($epostaToken) {
            $epostaToken->user->update(['email_verified_at' => now()]);
            $epostaToken->delete();
            return redirect()->route('home')->with('success', 'E-posta adresiniz doğrulandı.');
        }
        return redirect()->route('home')->with('error', 'Geçersiz veya süresi dolmuş doğrulama linki.');
    }
}
