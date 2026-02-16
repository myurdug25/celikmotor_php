@extends('base')

@section('title', 'Çelik Motor Aksesuar - Motosiklet ve ATV Yedek Parçaları')
@section('body_class', 'home-page')

@section('content')
@if($bannerlar->isNotEmpty())
<section class="hero-banner-vip">
    <div id="homeCarousel" class="hero-carousel-vip hero-carousel-custom">
        <div class="hero-carousel-inner-custom">
            @foreach($bannerlar as $i => $banner)
            @php
                $bg = is_object($banner) ? ($banner->gradient ?? null) : ($banner['gradient'] ?? null);
                $resim = is_object($banner) ? ($banner->resim ?? null) : ($banner['resim'] ?? null);
                $baslik = is_object($banner) ? ($banner->baslik ?? '') : ($banner['baslik'] ?? '');
                $aciklama = is_object($banner) ? ($banner->aciklama ?? null) : ($banner['aciklama'] ?? null);
                $butonMetni = is_object($banner) ? ($banner->buton_metni ?? null) : ($banner['buton_metni'] ?? null);
                $butonUrl = is_object($banner) ? ($banner->buton_url ?? null) : ($banner['buton_url'] ?? null);
            @endphp
            @php $defaultGradient = 'linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 45%, rgba(185,28,28,0.4) 100%)'; @endphp
            <div class="hero-slide-item {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}" @if(!$resim && ($bg ?? null)) style="background: {{ $bg }};" @endif>
                <div class="hero-slide-bg" @if($resim) style="background-image: url('{{ asset('images/' . $resim) }}'); background-size: cover; background-position: center; background-repeat: no-repeat;" @else style="background: {{ $bg ?? $defaultGradient }};" @endif></div>
                <div class="hero-overlay"></div>
                <div class="hero-caption-vip">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-7">
                                @if($aciklama)<p class="hero-brand-vip">{{ $aciklama }}</p>@endif
                                <h1 class="hero-title-vip">{{ $baslik }}</h1>
                                @if($butonMetni && $butonUrl)
                                <a href="{{ $butonUrl }}" class="btn-hero-cta-vip">{{ $butonMetni }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-footer-vip d-none d-md-flex">
                    <span class="hero-url-vip">www.celikmotoraksesuar.com</span>
                </div>
            </div>
            @endforeach
        </div>
        <div class="hero-indicators-custom">
            @foreach($bannerlar as $idx => $b)
            <button type="button" class="hero-dot {{ $idx === 0 ? 'active' : '' }}" data-slide-to="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
            @endforeach
        </div>
        <button class="hero-control-prev hero-control-vip" type="button" aria-label="Önceki">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="hero-control-next hero-control-vip" type="button" aria-label="Sonraki">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</section>
@endif

@if($kasklarUrunler->isNotEmpty())
<section class="section-elegant home-section mb-5 py-5">
    <div class="container container-home">
        <div class="section-header-elegant mb-4">
            <h2 class="section-title-elegant">Kasklar</h2>
            @if($kasklarKategori)
            <a href="{{ route('kategori_detay', $kasklarKategori->slug) }}" class="section-link-elegant">Kategoriye Git →</a>
            @else
            <a href="{{ route('urun_listesi') }}" class="section-link-elegant">Kategoriye Git →</a>
            @endif
        </div>
        <div class="home-product-scroll">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 home-product-row">
                @foreach($kasklarUrunler as $urun)
                <div class="col">@include('urunler._product_card', ['urun' => $urun])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if($montlarUrunler->isNotEmpty())
<section class="section-elegant home-section mb-5 py-5">
    <div class="container container-home">
        <div class="section-header-elegant mb-4">
            <h2 class="section-title-elegant">Montlar</h2>
            @if($montlarKategori)
            <a href="{{ route('kategori_detay', $montlarKategori->slug) }}" class="section-link-elegant">Kategoriye Git →</a>
            @else
            <a href="{{ route('urun_listesi') }}" class="section-link-elegant">Kategoriye Git →</a>
            @endif
        </div>
        <div class="home-product-scroll">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 home-product-row">
                @foreach($montlarUrunler as $urun)
                <div class="col">@include('urunler._product_card', ['urun' => $urun])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if($kategorilerGrid->isNotEmpty())
<section class="section-elegant home-section mb-5 py-5">
    <div class="container container-home">
        <h2 class="section-title-elegant mb-4">Kategoriler</h2>
        <div class="row row-cols-2 row-cols-md-4 g-4 category-grid-red">
            @foreach($kategorilerGrid as $k)
            <div class="col">
                <a href="{{ route('kategori_detay', $k->slug) }}" class="category-card-red">
                    <span class="category-card-red-title">{{ $k->ad }}</span>
                    <span class="category-card-red-btn">İNCELE</span>
                    @if(!empty($k->resim))
                    <img src="{{ asset('images/' . $k->resim) }}" alt="{{ $k->ad }}" class="category-card-red-img" loading="lazy">
                    @else
                    <img src="https://via.placeholder.com/400x280/1a1a1a/ffffff?text={{ rawurlencode($k->ad) }}" alt="{{ $k->ad }}" class="category-card-red-img" loading="lazy">
                    @endif
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($oneCikanUrunler->isNotEmpty())
<section id="urunler" class="section-elegant home-section mb-5 py-5">
    <div class="container container-home">
        <div class="section-header-elegant mb-4">
            <h2 class="section-title-elegant">Öne Çıkan Ürünler</h2>
            <a href="{{ route('urun_listesi') }}" class="section-link-elegant">Kategoriye Git →</a>
        </div>
        <div class="home-product-scroll">
            <div class="row g-4 home-product-row">
                @foreach($oneCikanUrunler as $urun)
                <div class="col-lg-3 col-md-4 col-sm-6">@include('urunler._product_card', ['urun' => $urun])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if($cantalarUrunler->isNotEmpty())
<section class="section-elegant home-section mb-5 py-5">
    <div class="container container-home">
        <div class="section-header-elegant mb-4">
            <h2 class="section-title-elegant">Çantalar</h2>
            @if($cantalarKategori)
            <a href="{{ route('kategori_detay', $cantalarKategori->slug) }}" class="section-link-elegant">Kategoriye Git →</a>
            @else
            <a href="{{ route('urun_listesi') }}" class="section-link-elegant">Kategoriye Git →</a>
            @endif
        </div>
        <div class="home-product-scroll">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 home-product-row">
                @foreach($cantalarUrunler as $urun)
                <div class="col">@include('urunler._product_card', ['urun' => $urun])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if($indirimliUrunler->isNotEmpty())
<section id="indirimler" class="section-elegant section-elegant-alt home-section mb-5 py-5">
    <div class="container container-home">
        <div class="section-header-elegant mb-4">
            <h2 class="section-title-elegant">İndirimli Ürünler</h2>
            <a href="{{ route('indirim_urunleri') }}" class="section-link-elegant">Kategoriye Git →</a>
        </div>
        <div class="home-product-scroll">
            <div class="row g-4 home-product-row">
                @foreach($indirimliUrunler as $urun)
                <div class="col-lg-3 col-md-4 col-sm-6">@include('urunler._product_card', ['urun' => $urun])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if($markalar->isNotEmpty())
<section class="section-elegant section-elegant-alt markalar-section home-section mb-5 py-5">
    <div class="container container-home">
        <div class="section-header-elegant mb-4">
            <h2 class="section-title-elegant">Markalar</h2>
            <a href="{{ route('urun_listesi') }}" class="section-link-elegant">Tümünü Gör →</a>
        </div>
        <div class="brand-carousel-wrapper position-relative">
            <div class="brand-carousel" id="brand-carousel">
                @foreach($markalar as $marka)
                <div class="brand-card-vipmoto">
                    <a href="{{ route('marka_detay', $marka->id) }}" class="brand-link-vipmoto">
                        @if($marka->logo)
                        <img src="{{ asset('images/' . $marka->logo) }}" alt="{{ $marka->ad }}" class="brand-logo-vipmoto-carousel" loading="lazy">
                        @else
                        <div class="brand-placeholder-vipmoto">{{ $marka->ad }}</div>
                        @endif
                    </a>
                </div>
                @endforeach
            </div>
            <button class="carousel-nav prev" type="button" onclick="scrollCarousel('brand-carousel', -1)"><i class="fas fa-chevron-left"></i></button>
            <button class="carousel-nav next" type="button" onclick="scrollCarousel('brand-carousel', 1)"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</section>
@endif

@if($bannerlar->isEmpty() && $kasklarUrunler->isEmpty() && $oneCikanUrunler->isEmpty() && $indirimliUrunler->isEmpty() && $markalar->isEmpty())
<section class="section-elegant home-section py-5">
    <div class="container text-center py-5">
        <h2 class="section-title-elegant mb-4">Hoş Geldiniz</h2>
        <p class="lead text-muted mb-4">Çelik Motor Aksesuar'a hoş geldiniz. Ürünlerimizi keşfetmek için aşağıdaki bağlantıyı kullanabilirsiniz.</p>
        <a href="{{ route('urun_listesi') }}" class="btn-hero-cta-vip">Tüm Ürünlere Git</a>
    </div>
</section>
@endif

@section('extra_js')
<script>
function scrollCarousel(id,d){var c=document.getElementById(id);if(c)c.scrollBy({left:d*300,behavior:'smooth'});}
(function(){
var carousel=document.getElementById('homeCarousel');
if(!carousel)return;
var inner=carousel.querySelector('.hero-carousel-inner-custom');
var slides=carousel.querySelectorAll('.hero-slide-item');
var dots=carousel.querySelectorAll('.hero-dot');
var prevBtn=carousel.querySelector('.hero-control-prev');
var nextBtn=carousel.querySelector('.hero-control-next');
var total=slides.length;
if(total<=1)return;
var current=0;
var autoTimer;
function goTo(idx){current=(idx+total)%total;slides.forEach(function(s,i){s.classList.toggle('active',i===current);});dots.forEach(function(d,i){d.classList.toggle('active',i===current);});}
function next(){goTo(current+1);}
function prev(){goTo(current-1);}
function startAuto(){clearInterval(autoTimer);autoTimer=setInterval(next,5000);}
function stopAuto(){clearInterval(autoTimer);}
carousel.addEventListener('mouseenter',stopAuto);
carousel.addEventListener('mouseleave',startAuto);
if(prevBtn)prevBtn.addEventListener('click',function(e){e.preventDefault();prev();startAuto();});
if(nextBtn)nextBtn.addEventListener('click',function(e){e.preventDefault();next();startAuto();});
dots.forEach(function(d,i){d.addEventListener('click',function(){goTo(i);startAuto();});});
startAuto();
})();
</script>
@endsection
