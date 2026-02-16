@extends('admin.layout')

@section('title', 'Site Ayarları')

@section('content')
<h2 class="mb-4">Site Ayarları</h2>
<form method="post" action="{{ route('admin.site-ayari.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card mb-3">
        <div class="card-header">Genel</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Site Adı</label>
                <input type="text" name="site_adi" class="form-control" value="{{ old('site_adi', $ayar->site_adi) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Footer Kısa Metin</label>
                <textarea name="footer_kisa_metin" class="form-control" rows="2">{{ old('footer_kisa_metin', $ayar->footer_kisa_metin) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Footer Kategoriler Başlığı</label>
                <input type="text" name="footer_kategoriler_baslik" class="form-control" value="{{ old('footer_kategoriler_baslik', $ayar->footer_kategoriler_baslik ?? 'Kategoriler') }}" placeholder="Kategoriler">
                <small class="text-muted">Footer'daki kategoriler bölümünün başlığı. Boş bırakılırsa "Kategoriler" kullanılır.</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Copyright</label>
                <input type="text" name="copyright_metin" class="form-control" value="{{ old('copyright_metin', $ayar->copyright_metin) }}">
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">İletişim</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="telefon" class="form-control" value="{{ old('telefon', $ayar->telefon) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">E-posta</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $ayar->email) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Adres</label>
                    <input type="text" name="adres" class="form-control" value="{{ old('adres', $ayar->adres) }}">
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Logo & Favicon (Sekme / Tarayıcı İkonu)</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Logo</label>
                    @if($ayar->logo ?? null)
                        <div class="mb-2">
                            <img src="{{ asset('images/' . $ayar->logo) }}" alt="Mevcut logo" class="img-thumbnail" style="max-height: 80px;">
                        </div>
                    @endif
                    <input type="file" name="logo" class="form-control" accept="image/*">
                    <small class="text-muted">Header'da görünen site logosu. PNG, JPG, WEBP.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Favicon (Sekme İkonu)</label>
                    @if($ayar->favicon ?? null)
                        <div class="mb-2">
                            <img src="{{ asset('images/' . $ayar->favicon) }}" alt="Mevcut favicon" class="img-thumbnail" style="max-height: 48px;">
                        </div>
                    @else
                        <div class="mb-2">
                            <img src="{{ asset('images/favicon.png') }}" alt="Varsayılan favicon" class="img-thumbnail" style="max-height: 48px;" onerror="this.style.display='none'">
                        </div>
                    @endif
                    <input type="file" name="favicon" class="form-control" accept="image/*,.ico">
                    <small class="text-muted">Tarayıcı sekmesindeki ikon. 32x32 veya 64x64 PNG önerilir.</small>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">Üst Bar & Arama</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Promo Metin</label>
                <input type="text" name="promo_metin" class="form-control" value="{{ old('promo_metin', $ayar->promo_metin) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Arama Placeholder</label>
                <input type="text" name="arama_placeholder" class="form-control" value="{{ old('arama_placeholder', $ayar->arama_placeholder) }}">
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
</form>
@endsection
