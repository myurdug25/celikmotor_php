<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Yorum;
use Illuminate\Http\Request;

class YorumController extends Controller
{
    public function index(Request $request)
    {
        $query = Yorum::with('urun');
        if ($request->filled('onaylandi')) {
            $query->where('onaylandi', $request->onaylandi === '1');
        }
        $yorumlar = $query->orderByDesc('id')->paginate(20);
        return view('admin.yorum.index', compact('yorumlar'));
    }

    public function edit($id)
    {
        $yorum = Yorum::with('urun')->findOrFail($id);
        return view('admin.yorum.edit', compact('yorum'));
    }

    public function update(Request $request, $id)
    {
        $yorum = Yorum::findOrFail($id);
        $yorum->onaylandi = $request->has('onaylandi');
        $yorum->save();
        return redirect()->route('admin.yorum.index')->with('success', 'Yorum güncellendi.');
    }

    public function destroy($id)
    {
        Yorum::findOrFail($id)->delete();
        return redirect()->route('admin.yorum.index')->with('success', 'Yorum silindi.');
    }
}
