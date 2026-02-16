@extends('urunler.hesabim.layout')

@section('title', 'Bildirimler')

@section('hesabim_content')
<h2 class="mb-4">Bildirim Tercihleri</h2>
<form method="post">
    @csrf
    <div class="form-check mb-2"><input type="checkbox" name="bildirim_eposta" value="1" class="form-check-input" id="eposta" {{ old('bildirim_eposta', $profil->bildirim_eposta) ? 'checked' : '' }}><label class="form-check-label" for="eposta">Sipariş bildirimleri (e-posta)</label></div>
    <div class="form-check mb-2"><input type="checkbox" name="bildirim_sms" value="1" class="form-check-input" id="sms" {{ old('bildirim_sms', $profil->bildirim_sms) ? 'checked' : '' }}><label class="form-check-label" for="sms">SMS bildirimleri</label></div>
    <div class="form-check mb-3"><input type="checkbox" name="kampanya_eposta" value="1" class="form-check-input" id="kampanya" {{ old('kampanya_eposta', $profil->kampanya_eposta) ? 'checked' : '' }}><label class="form-check-label" for="kampanya">Kampanya e-postaları</label></div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
</form>
@endsection
