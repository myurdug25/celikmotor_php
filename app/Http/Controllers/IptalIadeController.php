<?php

namespace App\Http\Controllers;

use App\Models\IptalIadeTalebi;
use App\Models\Siparis;
use App\Models\SiparisItem;
use Illuminate\Http\Request;

class IptalIadeController extends Controller
{
    public function index()
    {
        $talepler = IptalIadeTalebi::where('musteri_id', auth()->id())
            ->with(['siparis', 'siparisItem.urun', 'satici'])
            ->orderByDesc('created_at')
            ->get();
        return view('urunler.iptal_iade_index', ['talepler' => $talepler]);
    }

    public function olusturForm(int $siparis_item_id)
    {
        $item = SiparisItem::whereHas('siparis', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['siparis', 'urun.satici'])
            ->findOrFail($siparis_item_id);

        $urun = $item->urun;
        if (!$urun || !$urun->satici_id) {
            return back()->with('error', 'Bu ürün için satıcı bilgisi bulunamıyor.');
        }

        // Zaten talep varsa
        $mevcut = IptalIadeTalebi::where('siparis_item_id', $siparis_item_id)
            ->whereIn('durum', [IptalIadeTalebi::DURUM_BEKLIYOR, IptalIadeTalebi::DURUM_INCELENIYOR])
            ->first();
        if ($mevcut) {
            return redirect()->route('iptal_iade_index')->with('info', 'Bu ürün için zaten bir talep mevcut.');
        }

        return view('urunler.iptal_iade_olustur', [
            'item' => $item,
            'satici' => $urun->satici,
            'iptal_sebepleri' => IptalIadeTalebi::IPTAL_SEBEPLERI,
            'iade_sebepleri' => IptalIadeTalebi::IADE_SEBEPLERI,
        ]);
    }

    public function olusturPost(Request $request)
    {
        $request->validate([
            'siparis_item_id' => 'required|exists:siparis_itemleri,id',
            'tur' => 'required|in:IPTAL,IADE',
            'sebepler_iptal' => 'nullable|array',
            'sebepler_iptal.*' => 'string|max:50',
            'sebepler_iade' => 'nullable|array',
            'sebepler_iade.*' => 'string|max:50',
            'aciklama' => 'nullable|string|max:2000',
        ]);

        $item = SiparisItem::whereHas('siparis', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['siparis', 'urun.satici'])
            ->findOrFail($request->siparis_item_id);

        $urun = $item->urun;
        if (!$urun || !$urun->satici_id) {
            return back()->with('error', 'Bu ürün için satıcı bilgisi bulunamıyor.');
        }

        $sebeplerArr = $request->tur === 'IADE'
            ? ($request->sebepler_iade ?? [])
            : ($request->sebepler_iptal ?? []);
        $sebepler = is_array($sebeplerArr) ? implode(',', array_filter($sebeplerArr)) : '';
        $aciklama = $request->input('aciklama', '');

        if (empty($sebepler) && empty(trim($aciklama))) {
            return back()->withInput()->with('error', 'Lütfen en az bir sebep işaretleyin veya açıklama yazın.');
        }

        IptalIadeTalebi::create([
            'siparis_id' => $item->siparis_id,
            'siparis_item_id' => $item->id,
            'musteri_id' => auth()->id(),
            'satici_id' => $urun->satici_id,
            'tur' => $request->tur,
            'sebepler' => $sebepler,
            'aciklama' => trim($aciklama),
            'durum' => IptalIadeTalebi::DURUM_BEKLIYOR,
        ]);

        return redirect()->route('iptal_iade_index')->with('success', 'İptal/İade talebiniz satıcıya iletildi. En kısa sürede değerlendirilecektir.');
    }
}
