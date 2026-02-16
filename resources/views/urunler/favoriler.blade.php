@extends('base')

@section('title', 'Favorilerim')
@section('body_class', 'favoriler-page')

@section('content')
<div class="favoriler-page-wrap">
    <div class="container container-favoriler">
        <nav aria-label="breadcrumb" class="favoriler-breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Ana Sayfa</a></li>
                <li class="breadcrumb-item active" aria-current="page">Favorilerim</li>
            </ol>
        </nav>

        <header class="favoriler-header">
            <h1 class="favoriler-title">Favorilerim</h1>
            <p class="favoriler-lead">Beğendiğiniz ürünler burada</p>
        </header>

        @auth
        <div class="favoriler-grid">
            @forelse($urunler as $urun)
            <div class="favoriler-col">@include('urunler._product_card', ['urun' => $urun, 'favorilerSayfasi' => true])</div>
            @empty
            <div class="favoriler-empty">
                <i class="far fa-heart"></i>
                <h3>Henüz favori ürününüz yok</h3>
                <p>Beğendiğiniz ürünlerin yanındaki kalp ikonuna tıklayarak favorilere ekleyebilirsiniz.</p>
                <a href="{{ route('urun_listesi') }}" class="btn-favoriler-cta">Alışverişe Başla</a>
            </div>
            @endforelse
        </div>
        @if(method_exists($urunler ?? null, 'links') && $urunler->hasPages())
        <nav class="favoriler-pagination mt-4">{{ $urunler->links() }}</nav>
        @endif
        @else
        <div class="favoriler-empty">
            <i class="far fa-heart"></i>
            <h3>Favorileri görmek için giriş yapın</h3>
            <p>Beğendiğiniz ürünleri kaydetmek için hesabınıza giriş yapmalısınız.</p>
            <a href="{{ route('kullanici_giris') }}" class="btn-favoriler-cta">Giriş Yap</a>
        </div>
        @endauth
    </div>
</div>
@endsection
