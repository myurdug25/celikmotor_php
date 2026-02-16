@extends('admin.layout')

@section('title', 'Yeni Banka')

@section('content')
<h2 class="mb-4">Yeni Banka</h2>
<form method="post" action="{{ route('admin.banka.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Sıra</label>
        <input type="number" name="sira" class="form-control" value="{{ old('sira', 0) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Logo</label>
        <input type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.banka.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
