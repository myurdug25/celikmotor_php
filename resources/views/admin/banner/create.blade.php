@extends('admin.layout')

@section('title', 'Yeni Banner')

@section('content')
<div class="admin-form-wrap">
<h2 class="mb-4"><i class="fas fa-image me-2 text-primary"></i>Yeni Banner Ekle</h2>
<form method="post" action="{{ route('admin.banner.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="card mb-3">
        <div class="card-header">İçerik</div>
        <div class="card-body">
    <div class="mb-3">
        <label class="form-label">Başlık *</label>
        <input type="text" name="baslik" class="form-control" required value="{{ old('baslik') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Banner Resmi</label>
        <input type="file" name="resim" class="form-control" accept="image/*" id="bannerResim">
        <div class="img-preview-wrap mt-2" id="bannerResimPreview">
            <div class="preview-label">Önizleme:</div>
            <img src="" alt="" class="d-block mt-1">
        </div>
        <p class="file-input-hint text-muted small">JPEG, PNG, GIF veya WebP. Maks. 20 MB. Hata alırsanız daha küçük dosya deneyin.</p>
    </div>
    <div class="mb-3">
        <label class="form-label">Açıklama</label>
        <textarea name="aciklama" class="form-control" rows="2">{{ old('aciklama') }}</textarea>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Buton Metni</label>
            <input type="text" name="buton_metni" class="form-control" value="{{ old('buton_metni') }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Buton URL</label>
            <input type="text" name="buton_url" class="form-control" value="{{ old('buton_url') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Sayfa Türü *</label>
            <select name="sayfa_turu" class="form-select" required>
                @foreach(\App\Models\Banner::SAYFA_TURU as $k => $v)
                <option value="{{ $k }}" {{ old('sayfa_turu', 'ANA') == $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Sıra</label>
            <input type="number" name="sira" class="form-control" value="{{ old('sira', 0) }}">
        </div>
        <div class="col-md-4 mb-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="aktif">Aktif</label>
            </div>
        </div>
    </div>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Kaydet</button>
        <a href="{{ route('admin.banner.index') }}" class="btn btn-outline-secondary">İptal</a>
    </div>
</form>
</div>
<script>
document.getElementById('bannerResim').addEventListener('change', function(e) {
    var wrap = document.getElementById('bannerResimPreview');
    var img = wrap.querySelector('img');
    if (e.target.files && e.target.files[0]) {
        var r = new FileReader();
        r.onload = function() { img.src = r.result; wrap.classList.add('has-preview'); };
        r.readAsDataURL(e.target.files[0]);
    } else { img.src = ''; wrap.classList.remove('has-preview'); }
});
</script>
@endsection
