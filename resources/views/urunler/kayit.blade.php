@extends('base')

@section('title', 'Kayıt Ol')
@section('body_class', 'auth-page-body')

@section('content')
<div class="auth-page-modern">
    <div class="auth-card-modern auth-card-wide">
        <h1 class="auth-title">Kayıt Ol</h1>
        <p class="auth-subtitle">Yeni hesap oluşturun</p>
        <form method="post" action="{{ route('kullanici_kayit') }}" class="auth-form-modern">
            @csrf
            <div class="auth-form-group">
                <label class="auth-form-label">Kullanıcı Adı *</label>
                <input type="text" name="username" class="auth-form-input" value="{{ old('username') }}" required placeholder="Kullanıcı adı">
            </div>
            <div class="row g-3">
                <div class="col-md-6 auth-form-group">
                    <label class="auth-form-label">Ad</label>
                    <input type="text" name="first_name" class="auth-form-input" value="{{ old('first_name') }}" placeholder="Adınız">
                </div>
                <div class="col-md-6 auth-form-group">
                    <label class="auth-form-label">Soyad</label>
                    <input type="text" name="last_name" class="auth-form-input" value="{{ old('last_name') }}" placeholder="Soyadınız">
                </div>
            </div>
            <div class="auth-form-group">
                <label class="auth-form-label">E-posta *</label>
                <input type="email" name="email" class="auth-form-input" value="{{ old('email') }}" required placeholder="ornek@email.com">
            </div>
            <div class="auth-form-group">
                <label class="auth-form-label">Şifre *</label>
                <input type="password" name="password" class="auth-form-input" required placeholder="En az 8 karakter">
            </div>
            <div class="auth-form-group">
                <label class="auth-form-label">Şifre (Tekrar) *</label>
                <input type="password" name="password_confirmation" class="auth-form-input" required placeholder="Şifreyi tekrar girin">
            </div>
            <div class="auth-form-group">
                <label class="auth-form-label">Hesap Türü</label>
                <div class="auth-radio-group">
                    <label class="auth-radio-label"><input type="radio" name="rol" value="MUSTERI" {{ old('rol', 'MUSTERI') === 'MUSTERI' ? 'checked' : '' }}> Müşteri (alışveriş için)</label>
                    <label class="auth-radio-label"><input type="radio" name="rol" value="SATICI" {{ old('rol') === 'SATICI' ? 'checked' : '' }}> Satıcı (ürün ekleyip satmak için)</label>
                </div>
            </div>
            <button type="submit" class="btn-auth-submit">Kayıt Ol</button>
        </form>
        <p class="auth-footer-text">Zaten hesabınız var mı? <a href="{{ route('kullanici_giris') }}">Giriş yapın</a></p>
    </div>
</div>
@endsection
