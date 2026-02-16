@extends('urunler.hesabim.layout')

@section('title', 'E-posta Değişikliği')

@section('hesabim_content')
<h2 class="mb-4">E-posta Değişikliği</h2>
<form method="post">
    @csrf
    <div class="mb-3"><label class="form-label">Yeni E-posta *</label><input type="email" name="yeni_email" class="form-control" value="{{ old('yeni_email', e(auth()->user()->email)) }}" required></div>
    <div class="mb-3"><label class="form-label">Mevcut Şifreniz *</label><input type="password" name="sifre" class="form-control" required></div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
</form>
@endsection
