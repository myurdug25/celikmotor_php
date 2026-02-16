<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marka;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MarkaController extends Controller
{
    public function index()
    {
        $markalar = Marka::orderBy('ad')->paginate(20);
        return view('admin.marka.index', compact('markalar'));
    }

    public function create()
    {
        return view('admin.marka.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        if ($request->hasFile('logo')) {
            $dir = public_path('images/markalar');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('logo')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('logo')->move($dir, $name);
            $data['logo'] = 'markalar/' . $name;
        }
        Marka::create($data);
        return redirect()->route('admin.marka.index')->with('success', 'Marka eklendi.');
    }

    public function edit($id)
    {
        $marka = Marka::findOrFail($id);
        return view('admin.marka.edit', compact('marka'));
    }

    public function update(Request $request, $id)
    {
        $marka = Marka::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'aciklama' => 'nullable|string',
            'aktif' => 'boolean',
        ]);
        $data['aktif'] = $request->has('aktif');
        if ($request->hasFile('logo')) {
            $dir = public_path('images/markalar');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('logo')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('logo')->move($dir, $name);
            $data['logo'] = 'markalar/' . $name;
        }
        $marka->update($data);
        return redirect()->route('admin.marka.index')->with('success', 'Marka güncellendi.');
    }

    public function destroy($id)
    {
        Marka::findOrFail($id)->delete();
        return redirect()->route('admin.marka.index')->with('success', 'Marka silindi.');
    }
}
