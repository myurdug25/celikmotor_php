@extends('urunler.hesabim.layout')

@section('title', 'Adres Düzenle')

@section('hesabim_content')
<h2 class="mb-4">Adres Düzenle</h2>
<form method="post">
    @csrf
    <div class="mb-3"><label class="form-label">Başlık *</label><input type="text" name="baslik" class="form-control" value="{{ old('baslik', e($adres->baslik)) }}" required maxlength="50"></div>
    <div class="mb-3"><label class="form-label">Ad Soyad *</label><input type="text" name="ad_soyad" class="form-control" value="{{ old('ad_soyad', e($adres->ad_soyad)) }}" required maxlength="120"></div>
    <div class="mb-3"><label class="form-label">Telefon *</label><input type="text" name="telefon" class="form-control" value="{{ old('telefon', e($adres->telefon)) }}" required maxlength="20"></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">İl *</label><input type="text" name="il" class="form-control" value="{{ old('il', e($adres->il)) }}" required maxlength="50"></div>
        <div class="col-md-6 mb-3"><label class="form-label">İlçe *</label><input type="text" name="ilce" class="form-control" value="{{ old('ilce', e($adres->ilce)) }}" required maxlength="50"></div>
    </div>
    <div class="mb-3"><label class="form-label">Adres *</label><textarea name="adres" class="form-control" required maxlength="500">{{ old('adres', e($adres->adres)) }}</textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="varsayilan" value="1" class="form-check-input" id="varsayilan" {{ old('varsayilan', $adres->varsayilan) ? 'checked' : '' }}><label class="form-check-label" for="varsayilan">Varsayılan</label></div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('hesabim_adresler') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
