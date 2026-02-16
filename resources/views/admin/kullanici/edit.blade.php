@extends('admin.layout')

@section('title', 'Kullanıcı Düzenle')

@section('content')
<h2 class="mb-4">Kullanıcı Düzenle: {{ $kullanici->username }}</h2>
<form method="post" action="{{ route('admin.kullanici.update', $kullanici->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Kullanıcı Adı *</label>
        <input type="text" name="username" class="form-control" required value="{{ old('username', $kullanici->username) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ad Soyad *</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $kullanici->name) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">E-posta *</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email', $kullanici->email) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Yeni Şifre (boş bırakılırsa değişmez)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Yeni Şifre Tekrar</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Rol *</label>
        <select name="rol" class="form-select" required>
            @foreach(\App\Models\KullaniciProfil::ROL as $k => $v)
            <option value="{{ $k }}" {{ old('rol', $kullanici->profil->rol ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.kullanici.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
