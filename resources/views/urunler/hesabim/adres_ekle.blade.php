@extends('urunler.hesabim.layout')

@section('title', 'Yeni Adres')

@section('hesabim_content')
<div class="hesabim-page-modern">
    <h1 class="hesabim-page-title">Yeni Adres</h1>
    <form method="post" class="hesabim-form-modern">
        @csrf
        <div class="hesabim-form-row">
            <div class="hesabim-form-group">
                <label class="hesabim-form-label">Başlık *</label>
                <input type="text" name="baslik" class="hesabim-form-input form-control" value="{{ old('baslik') }}" required maxlength="50" placeholder="Örn: Ev, İş">
            </div>
            <div class="hesabim-form-group">
                <label class="hesabim-form-label">Ad Soyad *</label>
                <input type="text" name="ad_soyad" class="hesabim-form-input form-control" value="{{ old('ad_soyad') }}" required maxlength="120">
            </div>
        </div>
        <div class="hesabim-form-group">
            <label class="hesabim-form-label">Telefon *</label>
            <input type="text" name="telefon" class="hesabim-form-input form-control" value="{{ old('telefon') }}" required maxlength="20" placeholder="05XX XXX XX XX">
        </div>
        <div class="hesabim-form-row">
            <div class="hesabim-form-group">
                <label class="hesabim-form-label">İl *</label>
                <input type="text" name="il" class="hesabim-form-input form-control" value="{{ old('il') }}" required maxlength="50">
            </div>
            <div class="hesabim-form-group">
                <label class="hesabim-form-label">İlçe *</label>
                <input type="text" name="ilce" class="hesabim-form-input form-control" value="{{ old('ilce') }}" required maxlength="50">
            </div>
        </div>
        <div class="hesabim-form-group">
            <label class="hesabim-form-label">Adres *</label>
            <textarea name="adres" class="hesabim-form-input form-control" required maxlength="500" rows="3">{{ old('adres') }}</textarea>
        </div>
        <div class="hesabim-form-group">
            <label class="hesabim-form-label">Posta Kodu</label>
            <input type="text" name="posta_kodu" class="hesabim-form-input form-control" value="{{ old('posta_kodu') }}" maxlength="10" placeholder="34000">
        </div>
        <div class="hesabim-form-group">
            <div class="form-check">
                <input type="checkbox" name="varsayilan" value="1" class="form-check-input" id="varsayilan" {{ old('varsayilan') ? 'checked' : '' }}>
                <label class="form-check-label" for="varsayilan">Varsayılan adres olarak ayarla</label>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn-hesabim-kaydet">KAYDET</button>
            <a href="{{ route('hesabim_adresler') }}" class="btn btn-outline-secondary">İptal</a>
        </div>
    </form>
</div>
@endsection
