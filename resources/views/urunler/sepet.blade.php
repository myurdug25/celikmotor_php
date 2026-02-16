@extends('base')

@section('title', 'Sepetim')
@section('body_class', 'cart-page-body')

@section('content')
<div class="cart-page-modern">
    <div class="cart-page-header">
        <h1 class="cart-page-title"><i class="fas fa-shopping-bag me-2"></i>Sepetim</h1>
        <p class="cart-page-subtitle">{{ $sepet->itemler->count() }} ürün</p>
    </div>

    @if($sepet->itemler->isEmpty())
    <div class="cart-empty-modern">
        <div class="cart-empty-icon"><i class="fas fa-shopping-cart"></i></div>
        <h3>Sepetiniz boş</h3>
        <p class="text-muted">Alışverişe başlamak için ürün ekleyin.</p>
        <a href="{{ route('urun_listesi') }}" class="btn btn-primary btn-cart-cta"><i class="fas fa-arrow-left me-2"></i>Alışverişe Başla</a>
    </div>
    @else
    <div class="cart-modern-layout">
        <div class="cart-items-modern">
            @foreach($sepet->itemler as $item)
            <div class="cart-item-modern">
                <a href="{{ route('urun_detay', $item->urun->slug) }}" class="cart-item-img-modern">
                    @if($item->urun->resim)
                    <img src="{{ asset('images/' . $item->urun->resim) }}" alt="{{ $item->urun->ad }}" loading="lazy">
                    @else
                    <img src="https://via.placeholder.com/200x200/f5f5f5/999?text=Ürün" alt="{{ $item->urun->ad }}">
                    @endif
                </a>
                <div class="cart-item-body-modern">
                    <h3 class="cart-item-title-modern"><a href="{{ route('urun_detay', $item->urun->slug) }}">{{ $item->urun->ad }}</a></h3>
                    @if($item->beden)<span class="cart-item-beden">Beden: {{ $item->beden }}</span>@endif
                    <div class="cart-item-price-unit">₺{{ number_format($item->urun->fiyat, 2, ',', '.') }} / adet</div>

                    <div class="cart-item-actions-modern">
                        <div class="qty-stepper">
                            <form method="post" action="{{ route('sepet_guncelle', $item->id) }}" class="qty-form qty-minus-form">
                                @csrf
                                <input type="hidden" name="adet" value="{{ max(0, $item->adet - 1) }}">
                                <button type="submit" class="qty-btn qty-minus" title="{{ $item->adet <= 1 ? 'Kaldır' : 'Azalt' }}">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </form>
                            <span class="qty-value">{{ $item->adet }}</span>
                            <form method="post" action="{{ route('sepet_guncelle', $item->id) }}" class="qty-form qty-plus-form">
                                @csrf
                                <input type="hidden" name="adet" value="{{ min($item->maxAdet(), $item->adet + 1) }}">
                                <button type="submit" class="qty-btn qty-plus" title="Artır" {{ $item->adet >= $item->maxAdet() ? 'disabled' : '' }}>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </form>
                        </div>
                        <span class="cart-item-total-price">₺{{ number_format($item->araToplam(), 2, ',', '.') }}</span>
                        <form method="post" action="{{ route('sepet_sil', $item->id) }}" class="cart-remove-form" onsubmit="return confirm('Bu ürünü sepetten kaldırmak istiyor musunuz?')">
                            @csrf
                            <button type="submit" class="btn-remove-cart" title="Kaldır"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <aside class="cart-summary-modern-sticky">
            <div class="cart-summary-card">
                <h3 class="cart-summary-title">Sipariş Özeti</h3>
                <div class="cart-summary-row">
                    <span>Ara Toplam</span>
                    <span>₺{{ number_format($sepet->toplamFiyat(), 2, ',', '.') }}</span>
                </div>
                <div class="cart-summary-row cart-summary-total-row">
                    <span>Toplam</span>
                    <span class="total-amount">₺{{ number_format($sepet->toplamFiyat(), 2, ',', '.') }}</span>
                </div>
                <a href="{{ route('siparis_olustur') }}" class="btn btn-primary btn-checkout-full"><i class="fas fa-lock me-2"></i>Siparişi Tamamla</a>
                <a href="{{ route('urun_listesi') }}" class="btn btn-outline-secondary btn-continue-shopping"><i class="fas fa-arrow-left me-2"></i>Alışverişe Devam Et</a>
            </div>
        </aside>
    </div>
    @endif
</div>
@endsection
