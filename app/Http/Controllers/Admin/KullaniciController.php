<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KullaniciProfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KullaniciController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('profil');
        if ($request->filled('rol')) {
            $query->whereHas('profil', fn($q) => $q->where('rol', $request->rol));
        }
        if ($request->filled('ara')) {
            $q = $request->ara;
            $query->where(function ($qry) use ($q) {
                $qry->where('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }
        $kullanicilar = $query->orderByDesc('id')->paginate(20);
        return view('admin.kullanici.index', compact('kullanicilar'));
    }

    public function create()
    {
        return view('admin.kullanici.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:150|unique:users,username',
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|in:MUSTERI,SATICI,ADMIN',
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        KullaniciProfil::create(['user_id' => $user->id, 'rol' => $data['rol']]);
        return redirect()->route('admin.kullanici.index')->with('success', 'Kullanıcı eklendi.');
    }

    public function edit($id)
    {
        $kullanici = User::with('profil')->findOrFail($id);
        return view('admin.kullanici.edit', compact('kullanici'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'username' => 'required|string|max:150|unique:users,username,' . $id,
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'rol' => 'required|in:MUSTERI,SATICI,ADMIN',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        $profil = $user->profil ?? new KullaniciProfil(['user_id' => $user->id]);
        $profil->rol = $data['rol'];
        $profil->save();
        return redirect()->route('admin.kullanici.index')->with('success', 'Kullanıcı güncellendi.');
    }

    public function destroy($id)
    {
        if ((int) $id === auth()->id()) {
            return redirect()->route('admin.kullanici.index')->with('error', 'Kendi hesabınızı silemezsiniz.');
        }
        User::findOrFail($id)->delete();
        return redirect()->route('admin.kullanici.index')->with('success', 'Kullanıcı silindi.');
    }
}
