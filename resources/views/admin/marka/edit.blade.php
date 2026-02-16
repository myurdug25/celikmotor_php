@extends('admin.layout')

@section('title', 'Marka Düzenle')

@section('content')
<h2 class="mb-4">Marka Düzenle: {{ $marka->ad }}</h2>
<form method="post" action="{{ route('admin.marka.update', $marka->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad', $marka->ad) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Logo</label>
        @if($marka->logo)<p class="small text-muted">Mevcut: {{ $marka->logo }}</p>@endif
        <input type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $marka->aktif) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.marka.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
