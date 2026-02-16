<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteAyari;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteAyariController extends Controller
{
    public function edit()
    {
        $ayar = SiteAyari::getAyar();
        return view('admin.site-ayari.edit', compact('ayar'));
    }

    public function update(Request $request)
    {
        $ayar = SiteAyari::getAyar();
        $ayar->update($request->validate([
            'site_adi' => 'nullable|string|max:100',
            'footer_kisa_metin' => 'nullable|string',
            'footer_kategoriler_baslik' => 'nullable|string|max:100',
            'telefon' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'adres' => 'nullable|string|max:255',
            'promo_metin' => 'nullable|string|max:200',
            'arama_placeholder' => 'nullable|string|max:100',
            'varsayilan_meta_aciklama' => 'nullable|string|max:255',
            'varsayilan_sayfa_baslik' => 'nullable|string|max:120',
            'chatbot_baslik' => 'nullable|string|max:80',
            'chatbot_ilk_mesaj' => 'nullable|string',
            'chatbot_placeholder' => 'nullable|string|max:80',
            'copyright_metin' => 'nullable|string|max:200',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
        ]));
        if ($request->hasFile('logo')) {
            $dir = public_path('images/site');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('logo')->getClientOriginalExtension();
            $name = 'logo_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('logo')->move($dir, $name);
            $ayar->logo = 'site/' . $name;
            $ayar->save();
        }
        if ($request->hasFile('favicon')) {
            $dir = public_path('images/site');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('favicon')->getClientOriginalExtension();
            $name = 'favicon_' . time() . '.' . ($ext ?: 'ico');
            $request->file('favicon')->move($dir, $name);
            $ayar->favicon = 'site/' . $name;
            $ayar->save();
        }
        return redirect()->route('admin.site-ayari.edit')->with('success', 'Site ayarları güncellendi.');
    }
}
