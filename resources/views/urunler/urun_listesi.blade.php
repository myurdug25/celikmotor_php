@extends('base')

@section('title', ($title ?? 'Tüm Ürünler') . ' - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'urun-listesi-page-body')

@section('content')
<div class="urun-listesi-wrapper py-5">
<div class="container-fluid urun-listesi-page">
    <div class="row g-4">
        <div class="col-12 d-lg-none order-1 filters-mobile-wrap">
            <button class="btn btn-outline-dark btn-sm w-100 d-flex align-items-center justify-content-center gap-2 py-2 filter-toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobileFiltersCollapse" aria-expanded="false" aria-controls="mobileFiltersCollapse" id="filterToggleBtn">
                <i class="fas fa-sliders-h"></i>
                <span>Kategoriler &amp; Filtreler</span>
                <i class="fas fa-chevron-down filter-chevron"></i>
            </button>
            <div class="collapse" id="mobileFiltersCollapse">
                <div class="filters-mobile-panel mt-2">
                    @include('urunler._filter_sidebar_urun_listesi', ['id_prefix' => 'mobile'])
                </div>
            </div>
        </div>
        <aside class="col-lg-3 col-xl-2 d-none d-lg-block order-lg-1" id="categorySidebar">
            @include('urunler._filter_sidebar_urun_listesi', ['id_prefix' => ''])
        </aside>

        <div class="col-12 col-lg-9 col-xl-10 order-2 order-lg-2 urun-listesi-icerik">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb category-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-map-marker-alt me-1"></i>Anasayfa</a></li>
                    @if($secili_kategori ?? null)
                    <li class="breadcrumb-item"><a href="{{ route('urun_listesi') }}">Tüm Ürünler</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $secili_kategori->ad }}</li>
                    @else
                    <li class="breadcrumb-item active" aria-current="page">Tüm Ürünler</li>
                    @endif
                </ol>
            </nav>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-center sort-pills">
                    @php
                        $baseQ = request()->query();
                        $baseQExceptSiralama = collect($baseQ)->except('siralama', 'page')->all();
                        $sortParams = fn($s) => array_merge($baseQExceptSiralama, ['siralama' => $s]);
                        $sortUrl = fn($s) => route('urun_listesi') . '?' . http_build_query($sortParams($s));
                    @endphp
                    <a href="{{ $sortUrl('indirim_azalan') }}" class="btn btn-sm {{ ($siralama ?? '') == 'indirim_azalan' ? 'btn-dark' : 'btn-outline-secondary' }}">İndirim oranı azalan</a>
                    <a href="{{ $sortUrl('fiyat_artan') }}" class="btn btn-sm {{ ($siralama ?? '') == 'fiyat_artan' ? 'btn-dark' : 'btn-outline-secondary' }}">Fiyata Göre (Artan)</a>
                    <a href="{{ $sortUrl('fiyat_azalan') }}" class="btn btn-sm {{ ($siralama ?? '') == 'fiyat_azalan' ? 'btn-dark' : 'btn-outline-secondary' }}">Fiyata Göre (Azalan)</a>
                    <a href="{{ $sortUrl('isim_artan') }}" class="btn btn-sm {{ ($siralama ?? '') == 'isim_artan' ? 'btn-dark' : 'btn-outline-secondary' }}">Ürün Adına Göre (A&gt;Z)</a>
                    <a href="{{ $sortUrl('isim_azalan') }}" class="btn btn-sm {{ ($siralama ?? '') == 'isim_azalan' ? 'btn-dark' : 'btn-outline-secondary' }}">Ürün Adına Göre (Z&lt;A)</a>
                    <a href="{{ $sortUrl('stoktakiler') }}" class="btn btn-sm {{ ($siralama ?? '') == 'stoktakiler' ? 'btn-dark' : 'btn-outline-secondary' }}">Stoktakiler</a>
                </div>
                <div class="view-toggle">
                    <span class="view-icon active" data-view="grid" title="Izgara"><i class="fas fa-th-large"></i></span>
                    <span class="view-icon" data-view="list" title="Liste"><i class="fas fa-list"></i></span>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-md-3 product-grid-category" id="productGrid">
                @forelse($urunler ?? [] as $urun)
                <div class="col">
                    @include('urunler._product_card_listing_with_beden', ['urun' => $urun])
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-light text-center py-5">
                        <h5>Ürün bulunamadı</h5>
                        <p class="text-muted">Filtreleri değiştirerek tekrar deneyebilirsiniz.</p>
                        <a href="{{ route('urun_listesi') }}" class="btn btn-outline-dark">Tüm Filtreleri Temizle</a>
                    </div>
                </div>
                @endforelse
            </div>
            @if(isset($urunler) && method_exists($urunler, 'links'))
            <div class="mt-4">{{ $urunler->links() }}</div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection
