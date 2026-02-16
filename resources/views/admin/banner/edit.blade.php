@extends('admin.layout')

@section('title', 'Banner Düzenle')

@section('content')
<h2 class="mb-4">Banner Düzenle: {{ $banner->baslik }}</h2>
<form method="post" action="{{ route('admin.banner.update', $banner->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Başlık *</label>
        <input type="text" name="baslik" class="form-control" required value="{{ old('baslik', $banner->baslik) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Resim</label>
        @if($banner->resim)<p class="small text-muted">Mevcut: {{ $banner->resim }}</p>@endif
        <input type="file" name="resim" class="form-control" accept="image/*">
        <p class="file-input-hint text-muted small mt-1">JPEG, PNG, GIF veya WebP. Maks. 20 MB.</p>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Sayfa Türü *</label>
            <select name="sayfa_turu" class="form-select" required>
                @foreach(\App\Models\Banner::SAYFA_TURU as $k => $v)
                <option value="{{ $k }}" {{ old('sayfa_turu', $banner->sayfa_turu) == $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Sıra</label>
            <input type="number" name="sira" class="form-control" value="{{ old('sira', $banner->sira) }}">
        </div>
        <div class="col-md-4 mb-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $banner->aktif) ? 'checked' : '' }}>
                <label class="form-check-label" for="aktif">Aktif</label>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.banner.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
