@extends('urunler.hesabim.layout')

@section('title', 'Hesap Özeti')

@section('hesabim_content')
<div class="hesabim-page-modern">
    <h1 class="hesabim-page-title">Hesap Özeti</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="hesabim-stat-card">
                <span class="hesabim-stat-value">{{ $siparis_sayisi }}</span>
                <span class="hesabim-stat-label">Sipariş</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hesabim-stat-card">
                <span class="hesabim-stat-value">{{ $adres_sayisi }}</span>
                <span class="hesabim-stat-label">Adres</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hesabim-stat-card">
                <span class="hesabim-stat-value">{{ $favori_sayisi }}</span>
                <span class="hesabim-stat-label">Favori</span>
            </div>
        </div>
    </div>
    <hr class="hesabim-section-divider">
    <h2 class="hesabim-section-title">Son Siparişler</h2>
    @if($son_siparisler->isEmpty())
    <p class="text-muted mb-0">Henüz sipariş yok.</p>
    @else
    <div class="hesabim-order-list">
        @foreach($son_siparisler as $s)
        <a href="{{ route('siparis_detay', $s->siparis_no) }}" class="hesabim-order-item">
            <span class="hesabim-order-no">{{ e($s->siparis_no) }}</span>
            <span class="hesabim-order-total">₺{{ number_format($s->toplam_tutar, 2, ',', '.') }}</span>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
