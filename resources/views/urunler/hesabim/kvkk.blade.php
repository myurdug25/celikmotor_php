@extends('urunler.hesabim.layout')

@section('title', 'KVKK')

@section('hesabim_content')
<h2 class="mb-4">Kişisel Veriler (KVKK)</h2>
<form method="post">
    @csrf
    <div class="form-check mb-3"><input type="checkbox" name="kvkk_onay" value="1" class="form-check-input" id="kvkk" {{ old('kvkk_onay', $profil->kvkk_onay) ? 'checked' : '' }}><label class="form-check-label" for="kvkk">KVKK metnini okudum, kabul ediyorum</label></div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
</form>
@endsection
