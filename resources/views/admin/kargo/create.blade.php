@extends('admin.layout')

@section('title', 'Yeni Kargo')

@section('content')
<h2 class="mb-4">Yeni Kargo Bilgisi</h2>
<form method="post" action="{{ route('admin.kargo.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Kargo Ücreti (₺) *</label>
        <input type="number" name="kargo_ucreti" class="form-control" step="0.01" min="0" required value="{{ old('kargo_ucreti') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ücretsiz Kargo Minimum Tutar (₺)</label>
        <input type="number" name="ucretsiz_kargo_minimum_tutar" class="form-control" step="0.01" min="0" value="{{ old('ucretsiz_kargo_minimum_tutar') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Tahmini Teslimat Süresi</label>
        <input type="text" name="tahmini_teslimat_suresi" class="form-control" placeholder="2-4 iş günü" value="{{ old('tahmini_teslimat_suresi') }}">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.kargo.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
