@extends('base')

@section('title', $title ?? 'Ürün Düzenle')

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-edit text-danger me-2"></i>Ürün Düzenle</h1>
        <p class="satici-page-subtitle">{{ e($urun->ad) }}</p>
    </div>
    <form method="post" enctype="multipart/form-data">
        @csrf
        <div class="satici-card">
            <div class="satici-card-header">Ürün Bilgileri</div>
            <div class="satici-card-body">
                <div class="satici-form-group">
                    <label class="satici-form-label">Ürün Adı <span class="required">*</span></label>
                    <input type="text" name="ad" class="satici-form-control" required maxlength="200" value="{{ old('ad', e($urun->ad)) }}">
                </div>
                <div class="satici-form-group">
                    <label class="satici-form-label">Açıklama <span class="required">*</span></label>
                    <textarea name="aciklama" class="satici-form-control" required rows="5">{{ old('aciklama', e($urun->aciklama)) }}</textarea>
                </div>
                <div class="satici-form-row">
                    <div class="satici-form-group">
                        <label class="satici-form-label">Kategori <span class="required">*</span></label>
                        <select name="kategori_id" class="satici-form-control" required id="kategori_id">@foreach($kategoriler as $k)<option value="{{ $k->id }}" {{ old('kategori_id', $urun->kategori_id) == $k->id ? 'selected' : '' }}>{{ e($k->ad) }}</option>@endforeach</select>
                    </div>
                    <div class="satici-form-group">
                        <label class="satici-form-label">Alt Kategori</label>
                        <select name="alt_kategori_id" class="satici-form-control" id="alt_kategori_id"><option value="">Seçiniz</option>@foreach($alt_kategoriler ?? [] as $a)<option value="{{ $a->id }}" data-kid="{{ $a->kategori_id }}" {{ old('alt_kategori_id', $urun->alt_kategori_id) == $a->id ? 'selected' : '' }}>{{ e($a->ad) }}</option>@endforeach</select>
                    </div>
                </div>
                <div class="satici-form-group">
                    <label class="satici-form-label">Marka</label>
                    <select name="marka_id" class="satici-form-control"><option value="">Seçiniz</option>@foreach($markalar as $m)<option value="{{ $m->id }}" {{ old('marka_id', $urun->marka_id) == $m->id ? 'selected' : '' }}>{{ e($m->ad) }}</option>@endforeach</select>
                </div>
            </div>
        </div>
        <div class="satici-card">
            <div class="satici-card-header">Fiyat ve Stok</div>
            <div class="satici-card-body">
                <div class="satici-form-row">
                    <div class="satici-form-group">
                        <label class="satici-form-label">Fiyat (₺) <span class="required">*</span></label>
                        <input type="number" name="fiyat" class="satici-form-control" step="0.01" min="0" required value="{{ old('fiyat', $urun->fiyat) }}">
                    </div>
                    <div class="satici-form-group">
                        <label class="satici-form-label">Eski Fiyat (₺)</label>
                        <input type="number" name="eski_fiyat" class="satici-form-control" step="0.01" min="0" value="{{ old('eski_fiyat', $urun->eski_fiyat) }}">
                    </div>
                    <div class="satici-form-group">
                        <label class="satici-form-label">Stok <span class="required">*</span></label>
                        <input type="number" name="stok_adedi" class="satici-form-control" min="0" required value="{{ old('stok_adedi', $urun->stok_adedi) }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="satici-card">
            <div class="satici-card-header">Görsel</div>
            <div class="satici-card-body">
                @if($urun->resim)
                <div class="mb-3">
                    <label class="satici-form-label">Mevcut Resim</label>
                    <img src="{{ asset('images/' . $urun->resim) }}" alt="" class="satici-product-preview d-block" style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
                    <small class="text-muted">Yeni resim yüklerseniz mevcut resim değişir.</small>
                </div>
                @endif
                <div class="satici-form-group">
                    <label class="satici-form-label">Yeni Resim</label>
                    <label class="satici-file-upload d-block">
                        <input type="file" name="resim" accept="image/*" id="urunResim">
                        <div class="icon"><i class="fas fa-cloud-upload-alt"></i></div>
                        <div><strong>Dosya Seç</strong> (max 10 MB)</div>
                        <div id="urunResimPreview" class="mt-2 d-none"><img src="" alt="" style="width:120px;height:120px;object-fit:cover;border-radius:8px;"></div>
                    </label>
                </div>
                <div class="satici-form-group">
                    <div class="form-check">
                        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $urun->aktif) ? 'checked' : '' }}>
                        <label class="form-check-label" for="aktif">Ürün aktif</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="satici-form-actions">
            <button type="submit" class="satici-btn-primary"><i class="fas fa-save"></i> Güncelle</button>
            <a href="{{ route('satici_paneli') }}" class="satici-btn-outline"><i class="fas fa-times"></i> İptal</a>
        </div>
    </form>
</div>
<script>
document.getElementById('urunResim').addEventListener('change', function(e) {
    var preview = document.getElementById('urunResimPreview');
    var img = preview.querySelector('img');
    if (e.target.files && e.target.files[0]) { var r = new FileReader(); r.onload = function() { img.src = r.result; preview.classList.remove('d-none'); }; r.readAsDataURL(e.target.files[0]); } else { preview.classList.add('d-none'); }
});
var kid = document.getElementById('kategori_id'); var alt = document.getElementById('alt_kategori_id');
function filterAlt() { var v = parseInt(kid.value); Array.from(alt.options).forEach(function(o) { if (o.value === '') { o.style.display = ''; return; } o.style.display = (parseInt(o.dataset.kid) === v) ? '' : 'none'; o.selected = o.selected && o.style.display !== 'none'; }); }
kid.addEventListener('change', filterAlt); filterAlt();
</script>
@endsection
