@extends('urunler.hesabim.layout')

@section('title', 'Dil Tercihi')

@section('hesabim_content')
<h2 class="mb-4">Dil Tercihi</h2>
<form method="post">
    @csrf
    <div class="mb-3"><label class="form-label">Dil</label><select name="dil" class="form-select"><option value="tr" {{ ($profil->dil ?? 'tr') === 'tr' ? 'selected' : '' }}>Türkçe</option><option value="en" {{ ($profil->dil ?? '') === 'en' ? 'selected' : '' }}>English</option></select></div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
</form>
@endsection
