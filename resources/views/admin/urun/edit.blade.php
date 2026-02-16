@extends('admin.layout')

@section('title', 'Ürün Düzenle')

@section('content')
<h2 class="mb-4">Ürün Düzenle: {{ $urun->ad }}</h2>
<form method="post" action="{{ route('admin.urun.update', $urun->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card mb-3">
        <div class="card-header">Temel Bilgiler</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Ürün Adı *</label>
                    <input type="text" name="ad" class="form-control" required value="{{ old('ad', $urun->ad) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $urun->slug) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Kısa Açıklama</label>
                <input type="text" name="kisa_aciklama" class="form-control" value="{{ old('kisa_aciklama', $urun->kisa_aciklama) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Açıklama *</label>
                <textarea name="aciklama" class="form-control" rows="4" required>{{ old('aciklama', $urun->aciklama) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kategori *</label>
                    <select name="kategori_id" class="form-select" required id="kategori_id">
                        @foreach($kategoriler as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id', $urun->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->ad }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Alt Kategori</label>
                    <select name="alt_kategori_id" class="form-select" id="alt_kategori_id">
                        <option value="">Seçiniz</option>
                        @foreach($altKategoriler as $a)
                        <option value="{{ $a->id }}" data-kategori="{{ $a->kategori_id }}" {{ old('alt_kategori_id', $urun->alt_kategori_id) == $a->id ? 'selected' : '' }}>{{ $a->ad }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Marka</label>
                    <select name="marka_id" class="form-select">
                        <option value="">Seçiniz</option>
                        @foreach($markalar as $m)
                        <option value="{{ $m->id }}" {{ old('marka_id', $urun->marka_id) == $m->id ? 'selected' : '' }}>{{ $m->ad }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Satıcı</label>
                <select name="satici_id" class="form-select">
                    <option value="">Seçiniz</option>
                    @foreach($saticilar as $s)
                    <option value="{{ $s->id }}" {{ old('satici_id', $urun->satici_id) == $s->id ? 'selected' : '' }}>{{ $s->name }} ({{ $s->username }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Kime Göre</label>
                <select name="kime_gore" class="form-select">
                    <option value="">Seçiniz</option>
                    <option value="ERKEK" {{ old('kime_gore', $urun->kime_gore) == 'ERKEK' ? 'selected' : '' }}>Erkek</option>
                    <option value="KADIN" {{ old('kime_gore', $urun->kime_gore) == 'KADIN' ? 'selected' : '' }}>Kadın</option>
                    <option value="UNISEX" {{ old('kime_gore', $urun->kime_gore) == 'UNISEX' ? 'selected' : '' }}>Unisex</option>
                </select>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Fiyat ve Stok</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fiyat (₺) *</label>
                    <input type="number" name="fiyat" class="form-control" step="0.01" min="0" required value="{{ old('fiyat', $urun->fiyat) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Eski Fiyat (₺)</label>
                    <input type="number" name="eski_fiyat" class="form-control" step="0.01" min="0" value="{{ old('eski_fiyat', $urun->eski_fiyat) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Stok Adedi *</label>
                    <input type="number" name="stok_adedi" class="form-control" min="0" required value="{{ old('stok_adedi', $urun->stok_adedi) }}">
                </div>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktif" {{ old('aktif', $urun->aktif) ? 'checked' : '' }}>
                <label class="form-check-label" for="aktif">Aktif</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" name="onerilen" value="1" class="form-check-input" id="onerilen" {{ old('onerilen', $urun->onerilen) ? 'checked' : '' }}>
                <label class="form-check-label" for="onerilen">Önerilen</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" name="yeni_urun" value="1" class="form-check-input" id="yeni_urun" {{ old('yeni_urun', $urun->yeni_urun) ? 'checked' : '' }}>
                <label class="form-check-label" for="yeni_urun">Yeni Ürün</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="checkbox" name="indirimli" value="1" class="form-check-input" id="indirimli" {{ old('indirimli', $urun->indirimli) ? 'checked' : '' }}>
                <label class="form-check-label" for="indirimli">İndirimli</label>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Görsel</div>
        <div class="card-body">
            @if($urun->resim)<p class="small text-muted">Mevcut: {{ $urun->resim }}</p>@endif
            <input type="file" name="resim" class="form-control" accept="image/*">
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Beden ve Stok</div>
        <div class="card-body">
            <div id="bedenler">
                <div class="row mb-2">
                    <div class="col-5">Beden</div>
                    <div class="col-5">Stok</div>
                </div>
                @php $bedenler = $urun->bedenler; @endphp
                @for($i=0; $i<max(5, $bedenler->count()); $i++)
                <div class="row mb-2">
                    <div class="col-5"><input type="text" name="bedenler[]" class="form-control form-control-sm" placeholder="S, M, L..." value="{{ $bedenler->get($i)->beden ?? old('bedenler.'.$i) }}"></div>
                    <div class="col-5"><input type="number" name="beden_stok[]" class="form-control form-control-sm" min="0" value="{{ $bedenler->get($i)->stok_adedi ?? old('beden_stok.'.$i, 0) }}"></div>
                </div>
                @endfor
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Özellikler</div>
        <div class="card-body">
            @php $ozellikler = $urun->ozellikler; @endphp
            @for($i=0; $i<max(3, $ozellikler->count()); $i++)
            <div class="row mb-2">
                <div class="col-5"><input type="text" name="ozellik_adi[]" class="form-control form-control-sm" placeholder="Özellik adı" value="{{ $ozellikler->get($i)->ozellik_adi ?? old('ozellik_adi.'.$i) }}"></div>
                <div class="col-5"><input type="text" name="ozellik_degeri[]" class="form-control form-control-sm" placeholder="Değer" value="{{ $ozellikler->get($i)->ozellik_degeri ?? old('ozellik_degeri.'.$i) }}"></div>
            </div>
            @endfor
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
    <a href="{{ route('admin.urun.index') }}" class="btn btn-secondary">İptal</a>
</form>
<script>
document.getElementById('kategori_id').addEventListener('change', function() {
    var kid = this.value;
    document.querySelectorAll('#alt_kategori_id option[data-kategori]').forEach(function(opt) {
        opt.style.display = opt.dataset.kategori === kid ? '' : 'none';
    });
});
</script>
@endsection
