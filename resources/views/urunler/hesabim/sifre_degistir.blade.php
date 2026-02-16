@extends('urunler.hesabim.layout')

@section('title', 'Şifre Değişikliği')

@section('hesabim_content')
<h2 class="mb-4">Şifre Değişikliği</h2>
<form method="post">
    @csrf
    <div class="mb-3"><label class="form-label">Mevcut Şifre *</label><input type="password" name="mevcut_sifre" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Yeni Şifre *</label><input type="password" name="yeni_sifre" class="form-control" required minlength="8"></div>
    <div class="mb-3"><label class="form-label">Yeni Şifre (tekrar) *</label><input type="password" name="yeni_sifre_confirmation" class="form-control" required></div>
    <button type="submit" class="btn btn-primary">Değiştir</button>
</form>
@endsection
