<?php

namespace App\Http\Controllers;

use App\Models\Sepet;
use App\Models\SepetItem;
use App\Models\Urun;
use Illuminate\Http\Request;

class SepetController extends Controller
{
    protected function getOrCreateSepet(Request $request): Sepet
    {
        if (auth()->check()) {
            return Sepet::firstOrCreate(
                ['user_id' => auth()->id()],
                ['user_id' => auth()->id()]
            );
        }
        $sessionKey = $request->session()->getId();
        return Sepet::firstOrCreate(
            ['session_key' => $sessionKey],
            ['session_key' => $sessionKey]
        );
    }

    public function goster(Request $request)
    {
        $sepet = $this->getOrCreateSepet($request);
        $sepet->load('itemler.urun');
        return view('urunler.sepet', ['sepet' => $sepet, 'title' => 'Sepetim']);
    }

    public function ekle(Request $request, int $urun_id)
    {
        $urun = Urun::findOrFail($urun_id);
        if (!$urun->aktif) {
            return back()->with('error', 'Bu ürün satışta değil.');
        }
        $sepet = $this->getOrCreateSepet($request);
        $beden = $request->input('beden', '');
        $adet = max(1, (int) $request->input('adet', 1));
        
        $item = SepetItem::where('sepet_id', $sepet->id)->where('urun_id', $urun_id)->where('beden', $beden)->first();
        if ($item) {
            $item->adet += $adet;
            $item->save();
        } else {
            SepetItem::create([
                'sepet_id' => $sepet->id,
                'urun_id' => $urun_id,
                'adet' => $adet,
                'beden' => $beden,
            ]);
        }
        return back()->with('success', 'Ürün sepete eklendi.');
    }

    public function guncelle(Request $request, int $item_id)
    {
        $sepet = $this->getOrCreateSepet($request);
        $item = SepetItem::where('sepet_id', $sepet->id)->findOrFail($item_id);
        $adet = max(0, (int) $request->input('adet', 1));
        if ($adet <= 0) {
            $item->delete();
        } else {
            $item->adet = min($adet, $item->maxAdet());
            $item->save();
        }
        return back()->with('success', 'Sepet güncellendi.');
    }

    public function sil(Request $request, int $item_id)
    {
        $sepet = $this->getOrCreateSepet($request);
        SepetItem::where('sepet_id', $sepet->id)->where('id', $item_id)->delete();
        return back()->with('success', 'Ürün sepetten kaldırıldı.');
    }
}
