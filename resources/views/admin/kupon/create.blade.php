@extends('admin.layout')

@section('title', 'Yeni Kupon')

@section('content')
<h2 class="mb-4">Yeni İndirim Kuponu</h2>
<form method="post" action="{{ route('admin.kupon.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Kod *</label>
        <input type="text" name="kod" class="form-control" required value="{{ old('kod') }}" placeholder="ORNEGI20">
    </div>
    <div class="mb-3">
        <label class="form-label">İndirim Türü *</label>
        <select name="indirim_turu" class="form-select" required>
            <option value="YUZDE" {{ old('indirim_turu') == 'YUZDE' ? 'selected' : '' }}>Yüzde (%)</option>
            <option value="TUTAR" {{ old('indirim_turu') == 'TUTAR' ? 'selected' : '' }}>Tutar (₺)</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">İndirim Değeri *</label>
        <input type="number" name="indirim_degeri" class="form-control" step="0.01" min="0" required value="{{ old('indirim_degeri') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Minimum Tutar (₺)</label>
        <input type="number" name="minimum_tutar" class="form-control" step="0.01" min="0" value="{{ old('minimum_tutar', 0) }}">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Başlangıç Tarihi *</label>
            <input type="datetime-local" name="baslangic_tarihi" class="form-control" required value="{{ old('baslangic_tarihi') }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Bitiş Tarihi *</label>
            <input type="datetime-local" name="bitis_tarihi" class="form-control" required value="{{ old('bitis_tarihi') }}">
        </div>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.kupon.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
