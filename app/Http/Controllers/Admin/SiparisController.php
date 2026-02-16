<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siparis;
use Illuminate\Http\Request;

class SiparisController extends Controller
{
    public function index(Request $request)
    {
        $query = Siparis::with(['user', 'kargoBilgisi']);
        if ($request->filled('durum')) {
            $query->where('durum', $request->durum);
        }
        if ($request->filled('ara')) {
            $q = $request->ara;
            $query->where(function ($qry) use ($q) {
                $qry->where('siparis_no', 'like', "%{$q}%")
                    ->orWhere('ad', 'like', "%{$q}%")
                    ->orWhere('soyad', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('telefon', 'like', "%{$q}%");
            });
        }
        $siparisler = $query->orderByDesc('id')->paginate(20);
        return view('admin.siparis.index', compact('siparisler'));
    }

    public function show($id)
    {
        $siparis = Siparis::with(['user', 'urunler.urun', 'kargoBilgisi', 'odemeSecenegi', 'indirimKuponu'])->findOrFail($id);
        return view('admin.siparis.show', compact('siparis'));
    }

    public function edit($id)
    {
        $siparis = Siparis::with(['urunler.urun'])->findOrFail($id);
        return view('admin.siparis.edit', compact('siparis'));
    }

    public function update(Request $request, $id)
    {
        $siparis = Siparis::findOrFail($id);
        $data = $request->validate([
            'durum' => 'required|in:BEKLEMEDE,HAZIRLANIYOR,KARGODA,TESLIM_EDILDI,IPTAL_BEKLEMEDE,IPTAL',
            'kargo_takip_no' => 'nullable|string|max:100',
        ]);
        $siparis->update($data);
        return redirect()->route('admin.siparis.show', $id)->with('success', 'Sipariş güncellendi.');
    }
}
