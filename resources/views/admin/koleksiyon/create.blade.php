@extends('admin.layout')

@section('title', 'Yeni Koleksiyon')

@section('content')
<h2 class="mb-4">Yeni Koleksiyon</h2>
<form method="post" action="{{ route('admin.koleksiyon.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug (boş bırakılırsa ad'dan oluşturulur)</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Resim</label>
        <input type="file" name="resim" class="form-control" accept="image/*">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.koleksiyon.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
