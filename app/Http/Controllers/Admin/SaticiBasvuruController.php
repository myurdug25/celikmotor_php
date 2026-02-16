<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SaticiBasvuru;
use App\Models\KullaniciProfil;
use Illuminate\Http\Request;

class SaticiBasvuruController extends Controller
{
    public function index(Request $request)
    {
        $query = SaticiBasvuru::with('user');
        if ($request->filled('durum')) {
            $query->where('durum', $request->durum);
        }
        $basvurular = $query->orderByDesc('id')->paginate(20);
        return view('admin.satici-basvuru.index', compact('basvurular'));
    }

    public function show($id)
    {
        $basvuru = SaticiBasvuru::with('user')->findOrFail($id);
        return view('admin.satici-basvuru.show', compact('basvuru'));
    }

    public function update(Request $request, $id)
    {
        $basvuru = SaticiBasvuru::findOrFail($id);
        $request->validate([
            'durum' => 'required|in:BEKLEMEDE,ONAYLANDI,REDDEDILDI',
            'admin_notu' => 'nullable|string|max:500',
        ]);
        $basvuru->durum = $request->durum;
        $basvuru->admin_notu = $request->admin_notu;
        $basvuru->save();
        if ($request->durum === 'ONAYLANDI') {
            $profil = KullaniciProfil::firstOrCreate(
                ['user_id' => $basvuru->user_id],
                ['rol' => 'MUSTERI']
            );
            $profil->rol = 'SATICI';
            $profil->save();
        }
        return redirect()->route('admin.satici-basvuru.index')->with('success', 'Başvuru güncellendi.');
    }
}
