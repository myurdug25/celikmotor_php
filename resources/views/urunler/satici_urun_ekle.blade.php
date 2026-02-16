@extends('base')

@section('title', $title ?? 'Ürün Ekle')

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-plus-circle text-danger me-2"></i>Yeni Ürün Ekle</h1>
        <p class="satici-page-subtitle">Ürün bilgilerini eksiksiz doldurun. Kaliteli resim yükleyerek (800x800+ px önerilir) satış şansınızı artırın.</p>
    </div>
    <form method="post" enctype="multipart/form-data">
        @csrf
        <div class="satici-card">
            <div class="satici-card-header">Ürün Bilgileri</div>
            <div class="satici-card-body">
                <div class="satici-form-group">
                    <label class="satici-form-label">Ürün Adı <span class="required">*</span></label>
                    <input type="text" name="ad" class="satici-form-control" required maxlength="200" placeholder="Örn: Motosiklet Kaskı XYZ Pro" value="{{ old('ad') }}">
                </div>
                <div class="satici-form-group">
                    <label class="satici-form-label">Açıklama <span class="required">*</span></label>
                    <textarea name="aciklama" class="satici-form-control" required rows="5" placeholder="Ürünün özelliklerini, malzemesini ve kullanım alanlarını yazın">{{ old('aciklama') }}</textarea>
                </div>
                <div class="satici-form-row">
                    <div class="satici-form-group">
                        <label class="satici-form-label">Kategori <span class="required">*</span></label>
                        <select name="kategori_id" class="satici-form-control" required>
                            @foreach($kategoriler as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ e($k->ad) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="satici-form-group">
                        <label class="satici-form-label">Marka</label>
                        <select name="marka_id" class="satici-form-control">
                            <option value="">Seçiniz</option>
                            @foreach($markalar as $m)
                            <option value="{{ $m->id }}" {{ old('marka_id') == $m->id ? 'selected' : '' }}>{{ e($m->ad) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="satici-card">
            <div class="satici-card-header">Fiyat ve Stok</div>
            <div class="satici-card-body">
                <div class="satici-form-row">
                    <div class="satici-form-group">
                        <label class="satici-form-label">Fiyat (₺) <span class="required">*</span></label>
                        <input type="number" name="fiyat" class="satici-form-control" step="0.01" min="0" required placeholder="0.00" value="{{ old('fiyat') }}">
                    </div>
                    <div class="satici-form-group">
                        <label class="satici-form-label">Eski Fiyat (₺)</label>
                        <input type="number" name="eski_fiyat" class="satici-form-control" step="0.01" min="0" placeholder="İndirimli ise" value="{{ old('eski_fiyat') }}">
                    </div>
                    <div class="satici-form-group">
                        <label class="satici-form-label">Stok <span class="required">*</span></label>
                        <input type="number" name="stok_adedi" class="satici-form-control" min="0" required value="{{ old('stok_adedi', 0) }}">
                    </div>
                </div>
                <div class="satici-form-group">
                    <label class="satici-form-label">Kime Göre</label>
                    <select name="kime_gore" class="satici-form-control">
                        <option value="">Seçiniz</option>
                        <option value="ERKEK" {{ old('kime_gore') == 'ERKEK' ? 'selected' : '' }}>Erkek</option>
                        <option value="KADIN" {{ old('kime_gore') == 'KADIN' ? 'selected' : '' }}>Kadın</option>
                        <option value="UNISEX" {{ old('kime_gore') == 'UNISEX' ? 'selected' : '' }}>Unisex</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="satici-card">
            <div class="satici-card-header">Görsel</div>
            <div class="satici-card-body">
                <div class="satici-form-group">
                    <label class="satici-form-label">Ürün Resmi</label>
                    <label class="satici-file-upload d-block">
                        <input type="file" name="resim" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" id="urunResim">
                        <div class="icon"><i class="fas fa-cloud-upload-alt"></i></div>
                        <div><strong>Dosya Seç</strong> veya sürükleyip bırakın</div>
                        <small class="text-muted d-block mt-1">JPEG, PNG, GIF, WebP • Max 10 MB • Net görünüm için 1000×1000 px veya daha büyük yükleyin</small>
                        <div id="urunResimPreview" class="mt-2 d-none"><img src="" alt="" class="satici-product-preview" style="width:120px;height:120px;"></div>
                    </label>
                </div>
                <div class="satici-form-group">
                    <div class="form-check">
                        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="aktif">Ürünü aktif olarak yayınla</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="satici-form-actions">
            <button type="submit" class="satici-btn-primary"><i class="fas fa-save"></i> Kaydet</button>
            <a href="{{ route('satici_paneli') }}" class="satici-btn-outline"><i class="fas fa-times"></i> İptal</a>
        </div>
    </form>
</div>
<script>
document.getElementById('urunResim').addEventListener('change', function(e) {
    var preview = document.getElementById('urunResimPreview');
    var img = preview.querySelector('img');
    if (e.target.files && e.target.files[0]) {
        var r = new FileReader();
        r.onload = function() { img.src = r.result; preview.classList.remove('d-none'); };
        r.readAsDataURL(e.target.files[0]);
    } else { preview.classList.add('d-none'); }
});
</script>
@endsection
