@extends('admin.layout')

@section('title', 'Kupon Düzenle')

@section('content')
<h2 class="mb-4">Kupon Düzenle: {{ $kupon->kod }}</h2>
<form method="post" action="{{ route('admin.kupon.update', $kupon->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Kod *</label>
        <input type="text" name="kod" class="form-control" required value="{{ old('kod', $kupon->kod) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">İndirim Türü *</label>
        <select name="indirim_turu" class="form-select" required>
            <option value="YUZDE" {{ old('indirim_turu', $kupon->indirim_turu) == 'YUZDE' ? 'selected' : '' }}>Yüzde (%)</option>
            <option value="TUTAR" {{ old('indirim_turu', $kupon->indirim_turu) == 'TUTAR' ? 'selected' : '' }}>Tutar (₺)</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">İndirim Değeri *</label>
        <input type="number" name="indirim_degeri" class="form-control" step="0.01" min="0" required value="{{ old('indirim_degeri', $kupon->indirim_degeri) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Minimum Tutar (₺)</label>
        <input type="number" name="minimum_tutar" class="form-control" step="0.01" min="0" value="{{ old('minimum_tutar', $kupon->minimum_tutar) }}">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Başlangıç Tarihi *</label>
            <input type="datetime-local" name="baslangic_tarihi" class="form-control" required value="{{ old('baslangic_tarihi', $kupon->baslangic_tarihi?->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Bitiş Tarihi *</label>
            <input type="datetime-local" name="bitis_tarihi" class="form-control" required value="{{ old('bitis_tarihi', $kupon->bitis_tarihi?->format('Y-m-d\TH:i')) }}">
        </div>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $kupon->aktif) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.kupon.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
