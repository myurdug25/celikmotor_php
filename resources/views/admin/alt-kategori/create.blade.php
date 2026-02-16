@extends('admin.layout')

@section('title', 'Yeni Alt Kategori')

@section('content')
<h2 class="mb-4">Yeni Alt Kategori</h2>
<form method="post" action="{{ route('admin.alt-kategori.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori *</label>
        <select name="kategori_id" class="form-select" required>
            @foreach($kategoriler as $k)
            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->ad }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Slug (boş bırakılırsa ad'dan oluşturulur)</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.alt-kategori.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
