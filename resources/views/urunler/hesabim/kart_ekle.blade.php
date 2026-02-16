@extends('urunler.hesabim.layout')

@section('title', 'Yeni Kart')

@section('hesabim_content')
<h2 class="mb-4">Yeni Kart Ekle</h2>
<p class="text-muted small">Kart numarası ve CVV saklanmaz, sadece son 4 hane kaydedilir.</p>
<form method="post">
    @csrf
    <div class="mb-3"><label class="form-label">Kart Adı (takma ad) *</label><input type="text" name="kart_adi" class="form-control" value="{{ old('kart_adi') }}" required maxlength="50"></div>
    <div class="mb-3"><label class="form-label">Kart Üzerindeki İsim</label><input type="text" name="kart_uzerindeki_isim" class="form-control" value="{{ old('kart_uzerindeki_isim') }}" maxlength="100"></div>
    <div class="mb-3"><label class="form-label">Kart Numarası *</label><input type="text" name="kart_numarasi" class="form-control" placeholder="Son 4 hane kaydedilir" autocomplete="off"></div>
    <div class="mb-3"><label class="form-label">CVV *</label><input type="text" name="cvv" class="form-control" maxlength="4" autocomplete="off"></div>
    <div class="mb-3"><label class="form-label">Kart Tipi</label><select name="kart_tipi" class="form-select">@foreach(\App\Models\KayitliKart::KART_TIPI as $k=>$v)<option value="{{ $k }}">{{ e($v) }}</option>@endforeach</select></div>
    <div class="mb-3 form-check"><input type="checkbox" name="varsayilan" value="1" class="form-check-input" id="varsayilan" {{ old('varsayilan') ? 'checked' : '' }}><label class="form-check-label" for="varsayilan">Varsayılan kart</label></div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('hesabim_kartlar') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
