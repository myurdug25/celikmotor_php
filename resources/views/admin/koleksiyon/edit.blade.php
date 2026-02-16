@extends('admin.layout')

@section('title', 'Koleksiyon Düzenle')

@section('content')
<h2 class="mb-4">Koleksiyon Düzenle: {{ $koleksiyon->ad }}</h2>
<form method="post" action="{{ route('admin.koleksiyon.update', $koleksiyon->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Ad *</label>
        <input type="text" name="ad" class="form-control" required value="{{ old('ad', $koleksiyon->ad) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $koleksiyon->slug) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Resim</label>
        @if($koleksiyon->resim)<p class="small text-muted">Mevcut: {{ $koleksiyon->resim }}</p>@endif
        <input type="file" name="resim" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
        <label class="form-label">Ürünler (çoklu seçim)</label>
        <select name="urunler[]" class="form-select" multiple size="10">
            @foreach($urunler as $u)
            <option value="{{ $u->id }}" {{ $koleksiyon->urunler->contains($u) ? 'selected' : '' }}>{{ $u->ad }}</option>
            @endforeach
        </select>
        <small class="text-muted">Ctrl/Cmd ile çoklu seçim yapabilirsiniz.</small>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $koleksiyon->aktif) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.koleksiyon.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
