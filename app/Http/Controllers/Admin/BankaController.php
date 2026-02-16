<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banka;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BankaController extends Controller
{
    public function index()
    {
        $bankalar = Banka::orderBy('sira')->orderBy('ad')->paginate(20);
        return view('admin.banka.index', compact('bankalar'));
    }

    public function create()
    {
        return view('admin.banka.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'sira' => 'nullable|integer',
        ]);
        if ($request->hasFile('logo')) {
            $dir = public_path('images/bankalar');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('logo')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('logo')->move($dir, $name);
            $data['logo'] = 'bankalar/' . $name;
        }
        Banka::create($data);
        return redirect()->route('admin.banka.index')->with('success', 'Banka eklendi.');
    }

    public function edit($id)
    {
        $banka = Banka::findOrFail($id);
        return view('admin.banka.edit', compact('banka'));
    }

    public function update(Request $request, $id)
    {
        $banka = Banka::findOrFail($id);
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'sira' => 'nullable|integer',
        ]);
        if ($request->hasFile('logo')) {
            $dir = public_path('images/bankalar');
            if (!is_dir($dir)) { mkdir($dir, 0755, true); }
            $ext = $request->file('logo')->getClientOriginalExtension();
            $name = Str::slug($data['ad']) . '_' . time() . '.' . ($ext ?: 'jpg');
            $request->file('logo')->move($dir, $name);
            $data['logo'] = 'bankalar/' . $name;
        }
        $banka->update($data);
        return redirect()->route('admin.banka.index')->with('success', 'Banka güncellendi.');
    }

    public function destroy($id)
    {
        Banka::findOrFail($id)->delete();
        return redirect()->route('admin.banka.index')->with('success', 'Banka silindi.');
    }
}
