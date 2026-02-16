@extends('admin.layout')

@section('title', 'Yeni Ödeme Seçeneği')

@section('content')
<h2 class="mb-4">Yeni Ödeme Seçeneği</h2>
<form method="post" action="{{ route('admin.odeme.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Sıra</label>
        <input type="number" name="sira" class="form-control" value="{{ old('sira', 0) }}">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="kart_gerekli" value="1" class="form-check-input" id="kart" {{ old('kart_gerekli') ? 'checked' : '' }}>
        <label class="form-check-label" for="kart">Kart Gerekli</label>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.odeme.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
