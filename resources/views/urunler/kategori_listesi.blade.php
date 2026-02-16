@extends('base')

@section('title', 'Kategoriler - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'kategoriler-page')
@section('content')
<div class="kategoriler-page-wrap">
    <div class="container container-kategoriler">
        <nav aria-label="breadcrumb" class="kategoriler-breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Ana Sayfa</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kategoriler</li>
            </ol>
        </nav>

        <header class="kategoriler-header">
            <h1 class="kategoriler-title">Tüm Kategoriler</h1>
            <p class="kategoriler-lead">Ürünlerimize kategoriye göre göz atın</p>
        </header>

        <div class="kategoriler-grid">
            @forelse($kategoriler as $k)
            <a href="{{ route('kategori_detay', $k->slug) }}" class="kategori-card-modern">
                <span class="kategori-card-img">
                    @if(!empty($k->resim))
                    <img src="{{ asset('images/' . $k->resim) }}" alt="{{ $k->ad }}" loading="lazy">
                    @else
                    <span class="kategori-card-placeholder"><i class="fas fa-folder-open"></i></span>
                    @endif
                    <span class="kategori-card-overlay"></span>
                </span>
                <span class="kategori-card-info">
                    <span class="kategori-card-name">{{ $k->ad }}</span>
                    <span class="kategori-card-cta">İncele <i class="fas fa-arrow-right fa-xs"></i></span>
                </span>
            </a>
            @empty
            <div class="kategoriler-empty">
                <i class="fas fa-folder-open mb-3"></i>
                <p class="mb-0">Henüz kategori eklenmemiş.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
