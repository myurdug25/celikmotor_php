@extends('base')

@section('title', $urun->ad)
@section('body_class', 'product-detail-page-body')

@section('content')
<div class="product-detail-page product-detail-minimal">
    <div class="product-detail-header-row">
        <nav class="product-breadcrumb" aria-label="Breadcrumb">
            @foreach($breadcrumbs ?? [] as $i => $b)
                @if($b['url'])
                    <a href="{{ $b['url'] }}">{{ $b['label'] }}</a>
                    @if($i < count($breadcrumbs ?? []) - 1)<span class="breadcrumb-sep">›</span>@endif
                @else
                    <span class="breadcrumb-current">{{ $b['label'] }}</span>
                @endif
            @endforeach
        </nav>
        <a href="{{ url()->previous() }}" class="product-detail-back">‹ Önceki Sayfaya Dön</a>
    </div>
@php
    $galeriResimleri = [];
    if ($urun->resim) $galeriResimleri[] = $urun->resim;
    foreach ($urun->resimler as $r) {
        if ($r->resim) $galeriResimleri[] = $r->resim;
    }
    $galeriResimleri = array_values(array_unique($galeriResimleri));
    $anaResim = $galeriResimleri[0] ?? null;
@endphp
    <div class="row g-4 product-detail-main">
        <div class="col-lg-5">
            <div class="product-detail-gallery-main product-gallery-minimal">
                @if($anaResim)
                    <img src="{{ asset('images/' . $anaResim) }}" alt="{{ $urun->ad }}" class="product-detail-main-img" id="productMainImage" fetchpriority="high" decoding="async">
                @else
                    <img src="https://via.placeholder.com/600x600/fafafa/999?text={{ rawurlencode($urun->ad) }}" alt="{{ $urun->ad }}" class="product-detail-main-img" id="productMainImage">
                @endif
            </div>
            @if(count($galeriResimleri) > 1)
            <div class="product-detail-thumbs product-thumbs-minimal">
                @foreach($galeriResimleri as $idx => $path)
                    <button type="button" class="product-detail-thumb {{ $idx === 0 ? 'active' : '' }}" data-large="{{ asset('images/' . $path) }}">
                        <img src="{{ asset('images/' . $path) }}" alt="{{ $urun->ad }} {{ $idx + 1 }}">
                    </button>
                @endforeach
            </div>
            @endif
        </div>
        <div class="col-lg-7">
            <div class="product-info-main product-info-minimal">
                @if($urun->marka)
                <span class="product-info-brand">{{ $urun->marka->ad }}</span>
                @endif
                <h1 class="product-info-title">{{ $urun->ad }}</h1>
                <div class="product-info-price">
                    <span class="price-current">₺{{ number_format($urun->fiyat, 2, ',', '.') }}</span>
                    @if($urun->indirimli && $urun->eski_fiyat)
                        <span class="price-old">₺{{ number_format($urun->eski_fiyat, 2, ',', '.') }}</span>
                        @if($urun->fiyatDegisimYuzdesi() > 0)
                        <span class="price-discount-badge">%{{ $urun->fiyatDegisimYuzdesi() }} indirim</span>
                        @endif
                    @endif
                </div>
                @if($urun->stoktaVarMi())
                    <p class="product-stock-status in-stock">Stokta • Hızlı gönderim</p>
                @else
                    <p class="product-stock-status out-of-stock">Stokta yok</p>
                @endif
                <p class="product-short-desc">{{ $urun->kisa_aciklama ?? \Illuminate\Support\Str::limit(strip_tags($urun->aciklama), 220) }}</p>

                @if($urun->stoktaVarMi())
                <form method="post" action="{{ route('sepet_ekle', $urun->id) }}" class="product-action-form-minimal">
                    @csrf
                    @if($stoktaBedenler->isNotEmpty())
                    <div class="product-detail-variants">
                        <label class="product-variant-label">Beden</label>
                        <div class="variant-pill-group">
                            @foreach($stoktaBedenler as $index => $b)
                            <label class="variant-pill">
                                <input type="radio" name="beden" value="{{ $b->beden }}" {{ $index === 0 ? 'checked' : '' }}>
                                <span>{{ $b->beden }} ({{ $b->stok_adedi }})</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="product-qty-row-minimal">
                        <label for="adet" class="product-variant-label">Adet</label>
                        <input id="adet" type="number" name="adet" value="1" min="1" max="{{ max($urun->stok_adedi, $urun->toplamBedenStogu()) ?: 99 }}" class="product-qty-input-minimal">
                    </div>
                    <div class="product-actions-minimal">
                        <button type="submit" class="btn-add-cart-minimal">
                            <i class="fas fa-shopping-cart me-2"></i>Sepete Ekle
                        </button>
                        <form method="post" action="{{ route('favori_ekle', $urun->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-favorite-minimal" @if($favoriMi) disabled @endif>
                                <i class="{{ $favoriMi ? 'fas fa-heart' : 'far fa-heart' }}"></i>
                            </button>
                        </form>
                    </div>
                </form>
                @else
                    <p class="product-stock-status out-of-stock">Bu ürün şu anda stokta yok.</p>
                @endif

                <div class="product-benefits-minimal">
                    <span><i class="fas fa-truck"></i> 1500 ₺ üzeri ücretsiz kargo</span>
                    <span><i class="fas fa-percent"></i> Havale ile %5 indirim</span>
                    <span><i class="fas fa-credit-card"></i> Taksit imkanı</span>
                </div>
                @if($kargoBilgileri)
                <p class="product-meta-minimal"><strong>Tahmini teslimat:</strong> {{ $kargoBilgileri->tahmini_teslimat_suresi }} gün</p>
                @endif
            </div>
        </div>
    </div>

    <div class="product-detail-tabs product-tabs-minimal">
        <ul class="nav nav-tabs product-tabs" id="productTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="tab-ozellikler-tab" data-bs-toggle="tab" data-bs-target="#tab-ozellikler" type="button" role="tab">Ürün Özellikleri</button></li>
            <li class="nav-item"><button class="nav-link" id="tab-yorumlar-tab" data-bs-toggle="tab" data-bs-target="#tab-yorumlar" type="button" role="tab">Yorumlar</button></li>
            <li class="nav-item"><button class="nav-link" id="tab-odeme-tab" data-bs-toggle="tab" data-bs-target="#tab-odeme" type="button" role="tab">Ödeme</button></li>
            <li class="nav-item"><button class="nav-link" id="tab-mesaj-tab" data-bs-toggle="tab" data-bs-target="#tab-mesaj" type="button" role="tab">Satıcıya Mesaj</button></li>
        </ul>
        <div class="tab-content product-tabs-content" id="productTabsContent">
            <div class="tab-pane fade show active" id="tab-ozellikler" role="tabpanel">
                @if($urun->ozellikler->isNotEmpty())
                    <table class="product-features-table">
                        @foreach($urun->ozellikler as $oz)
                        <tr><th>{{ $oz->ozellik_adi }}</th><td>{{ $oz->ozellik_degeri }}</td></tr>
                        @endforeach
                    </table>
                @else
                    <div class="product-desc-content">{!! nl2br(e($urun->aciklama)) !!}</div>
                @endif
            </div>
            <div class="tab-pane fade" id="tab-yorumlar" role="tabpanel">
                @if($tumYorumlar->isEmpty())
                    <p class="text-muted mb-3">Bu ürün için henüz yorum yapılmamış.</p>
                @else
                    @php $ortalamaPuan = round($tumYorumlar->avg('puan'), 1); @endphp
                    <p class="mb-3"><strong>Ortalama:</strong> {{ $ortalamaPuan }}/5</p>
                    @foreach($tumYorumlar as $y)
                    <div class="review-item">
                        <div class="review-title"><span class="review-stars">@for($i=1;$i<=5;$i++)<i class="{{ $i<=($y->puan??0)?'fas':'far'}} fa-star"></i>@endfor</span> {{ $y->baslik }}</div>
                        <div class="review-meta">{{ $y->isim }} · {{ $y->created_at?->format('d.m.Y') }}</div>
                        <div class="review-text">{{ $y->icerik }}</div>
                    </div>
                    @endforeach
                @endif
                @auth
                <hr class="my-4">
                <h5 class="mb-3">Yorum Yaz</h5>
                <form method="post" action="{{ route('urun_yorum_ekle', $urun->id) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Başlık</label><input type="text" name="baslik" class="form-control" maxlength="200" required></div>
                        <div class="col-md-6"><label class="form-label">Puan</label><select name="puan" class="form-select" required>@for($i=5;$i>=1;$i--)<option value="{{$i}}">{{$i}} / 5</option>@endfor</select></div>
                        <div class="col-12"><label class="form-label">Yorumunuz</label><textarea name="icerik" class="form-control" rows="3" required></textarea></div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Gönder</button>
                </form>
                @else
                <p class="text-muted mt-3">Yorum yazmak için <a href="{{ route('kullanici_giris') }}">giriş yapın</a>.</p>
                @endauth
            </div>
            <div class="tab-pane fade" id="tab-odeme" role="tabpanel">
                @if($kargoBilgileri)
                <p><strong>Kargo:</strong> {{ $kargoBilgileri->ad }} — {{ number_format($kargoBilgileri->ucretsiz_kargo_minimum_tutar, 0, ',', '.') }} ₺ üzeri ücretsiz, tahmini {{ $kargoBilgileri->tahmini_teslimat_suresi }} gün.</p>
                @endif
                @if($odemeSecenekleri->isNotEmpty())
                <div class="payment-badges">@foreach($odemeSecenekleri as $o)<span class="payment-badge">{{ $o->ad }}</span>@endforeach</div>
                @endif
            </div>
            <div class="tab-pane fade" id="tab-mesaj" role="tabpanel">
                @auth
                <form method="post" action="{{ route('saticiya_mesaj_gonder', $urun->id) }}">
                    @csrf
                    <label class="form-label">Mesajınız</label>
                    <textarea name="mesaj" class="form-control" rows="3" required placeholder="Satıcıya soru veya mesajınız"></textarea>
                    <button type="submit" class="btn btn-primary mt-3">Gönder</button>
                </form>
                @else
                <p class="text-muted mb-0">Mesaj göndermek için <a href="{{ route('kullanici_giris') }}">giriş yapın</a>.</p>
                @endauth
            </div>
        </div>
    </div>

    @if($benzerUrunler->isNotEmpty())
    <section class="related-products-minimal mt-5">
        <h3 class="related-title">Benzer Ürünler</h3>
        <div class="row g-3 row-cols-2 row-cols-md-4">
            @foreach($benzerUrunler as $u)
            <div class="col">@include('urunler._product_card', ['urun' => $u])</div>
            @endforeach
        </div>
    </section>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var mainImg = document.getElementById('productMainImage');
    document.querySelectorAll('.product-detail-thumb').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var src = this.getAttribute('data-large');
            if (src && mainImg) mainImg.src = src;
            document.querySelectorAll('.product-detail-thumb').forEach(function(b){b.classList.remove('active');});
            this.classList.add('active');
        });
    });
});
</script>
@endsection
