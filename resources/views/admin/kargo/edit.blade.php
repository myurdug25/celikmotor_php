@extends('admin.layout')

@section('title', 'Kargo Düzenle')

@section('content')
<h2 class="mb-4">Kargo Düzenle: {{ $kargo->ad }}</h2>
<form method="post" action="{{ route('admin.kargo.update', $kargo->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad', $kargo->ad) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Kargo Ücreti (₺) *</label>
        <input type="number" name="kargo_ucreti" class="form-control" step="0.01" min="0" required value="{{ old('kargo_ucreti', $kargo->kargo_ucreti) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ücretsiz Kargo Minimum Tutar (₺)</label>
        <input type="number" name="ucretsiz_kargo_minimum_tutar" class="form-control" step="0.01" min="0" value="{{ old('ucretsiz_kargo_minimum_tutar', $kargo->ucretsiz_kargo_minimum_tutar) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Tahmini Teslimat Süresi</label>
        <input type="text" name="tahmini_teslimat_suresi" class="form-control" value="{{ old('tahmini_teslimat_suresi', $kargo->tahmini_teslimat_suresi) }}">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $kargo->aktif) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.kargo.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
