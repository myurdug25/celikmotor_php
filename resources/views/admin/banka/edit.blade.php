@extends('admin.layout')

@section('title', 'Banka Düzenle')

@section('content')
<h2 class="mb-4">Banka Düzenle: {{ $banka->ad }}</h2>
<form method="post" action="{{ route('admin.banka.update', $banka->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad', $banka->ad) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Sıra</label>
        <input type="number" name="sira" class="form-control" value="{{ old('sira', $banka->sira) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Logo</label>
        @if($banka->logo)<p class="small text-muted">Mevcut: {{ $banka->logo }}</p>@endif
        <input type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.banka.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
