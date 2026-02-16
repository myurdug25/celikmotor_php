@extends('admin.layout')

@section('title', 'Yeni Kategori')

@section('content')
<h2 class="mb-4">Yeni Kategori</h2>
<form method="post" action="{{ route('admin.kategori.store') }}" enctype="multipart/form-data">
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
        <label class="form-label">Üst Kategori</label>
        <select name="ust_kategori_id" class="form-select">
            <option value="">Yok</option>
            @foreach($ustKategoriler as $u)
            <option value="{{ $u->id }}" {{ old('ust_kategori_id') == $u->id ? 'selected' : '' }}>{{ $u->ad }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Resim</label>
        <input type="file" name="resim" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
        <label class="form-label">Açıklama</label>
        <textarea name="aciklama" class="form-control" rows="2">{{ old('aciklama') }}</textarea>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="aktif">Aktif</label>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="anasayfada_goster" value="1" class="form-check-input" id="anasayfa" {{ old('anasayfada_goster') ? 'checked' : '' }}>
        <label class="form-check-label" for="anasayfa">Anasayfada Göster</label>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="navbar_goster" value="1" class="form-check-input" id="navbar" {{ old('navbar_goster', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="navbar">Navbar'da Göster</label>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="footer_goster" value="1" class="form-check-input" id="footer" {{ old('footer_goster', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="footer">Footer'da Göster</label>
    </div>
    <div class="mb-3">
        <label class="form-label">Anasayfa Sırası</label>
        <input type="number" name="anasayfa_sira" class="form-control" value="{{ old('anasayfa_sira', 0) }}" placeholder="0 = ilk, 1 = ikinci...">
        <small class="text-muted">Anasayfada gösterilen kategorilerde sıralama. Küçük sayı önce görünür (örn: Kask=0, Mont=1, Pantolon=2).</small>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
