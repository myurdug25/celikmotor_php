@extends('admin.layout')

@section('title', 'Yeni Kullanıcı')

@section('content')
<h2 class="mb-4">Yeni Kullanıcı</h2>
<form method="post" action="{{ route('admin.kullanici.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Kullanıcı Adı *</label>
        <input type="text" name="username" class="form-control" required value="{{ old('username') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ad Soyad *</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">E-posta *</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Şifre *</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Şifre Tekrar *</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Rol *</label>
        <select name="rol" class="form-select" required>
            @foreach(\App\Models\KullaniciProfil::ROL as $k => $v)
            <option value="{{ $k }}" {{ old('rol') == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.kullanici.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
