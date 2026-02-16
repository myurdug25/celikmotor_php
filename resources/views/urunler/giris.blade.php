@extends('base')

@section('title', 'Giriş Yap')
@section('body_class', 'auth-page-body')

@section('content')
<div class="auth-page-modern">
    <div class="auth-card-modern">
        <h1 class="auth-title">Giriş Yap</h1>
        <p class="auth-subtitle">Hesabınıza giriş yapın</p>
        <form method="post" action="{{ route('kullanici_giris') }}" class="auth-form-modern">
            @csrf
            <input type="hidden" name="next" value="{{ request('next', old('next')) }}">
            <div class="auth-form-group">
                <label class="auth-form-label">Kullanıcı Adı veya E-posta</label>
                <input type="text" name="username" class="auth-form-input" value="{{ old('username') }}" required autofocus placeholder="Kullanıcı adı veya e-posta">
            </div>
            <div class="auth-form-group">
                <label class="auth-form-label">Şifre</label>
                <input type="password" name="password" class="auth-form-input" required placeholder="Şifreniz">
            </div>
            <div class="auth-form-group auth-form-check">
                <input type="checkbox" name="remember_me" value="1" id="remember_me" class="form-check-input" {{ old('remember_me', true) ? 'checked' : '' }}>
                <label for="remember_me" class="form-check-label">Oturumu açık tut</label>
            </div>
            <button type="submit" class="btn-auth-submit">Giriş Yap</button>
        </form>
        <p class="auth-footer-text">Hesabınız yok mu? <a href="{{ route('kullanici_kayit') }}">Kayıt olun</a></p>
    </div>
</div>
@endsection
