<div class="product-card-vipmoto product-card-elegant">
    @if($urun->indirimli && $urun->eski_fiyat)
    <span class="discount-badge-elegant">%{{ $urun->fiyatDegisimYuzdesi() }}</span>
    @endif
    <div class="product-image-wrapper-vipmoto product-image-elegant {{ !$urun->stoktaVarMi() ? 'out-of-stock' : '' }}">
        <a href="{{ route('urun_detay', $urun->slug) }}">
            @if($urun->resim)
            <img src="{{ asset('images/' . $urun->resim) }}" alt="{{ $urun->ad }}" class="product-image-vipmoto" loading="lazy" decoding="async">
            @else
            <img src="https://via.placeholder.com/300x300/f5f5f5/666?text=Ürün" alt="{{ $urun->ad }}" class="product-image-vipmoto" loading="lazy">
            @endif
        </a>
        @if($urun->stoktaVarMi())
        <span class="kargo-badge-elegant" title="Kargo"><i class="fas fa-truck"></i></span>
        @endif
    </div>
    <div class="product-info-vipmoto product-info-elegant">
        <a href="{{ route('urun_detay', $urun->slug) }}" class="product-title-elegant">{{ \Illuminate\Support\Str::limit($urun->ad, 40) }}</a>
        <div class="product-price-elegant">
            @if($urun->indirimli && $urun->eski_fiyat)
            <span class="old-price-elegant">₺{{ number_format($urun->eski_fiyat, 2) }}</span>
            @endif
            <span class="current-price-elegant">₺{{ number_format($urun->fiyat, 2) }}</span>
        </div>
        <div class="product-actions-elegant">
            @if(($favorilerSayfasi ?? false) && auth()->check() && \App\Models\Favori::where('user_id', auth()->id())->where('urun_id', $urun->id)->exists())
            <form method="post" action="{{ route('favori_sil', $urun->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="action-icon-elegant text-danger" title="Favorilerden Kaldır"><i class="fas fa-heart"></i></button>
            </form>
            @else
            <form method="post" action="{{ route('favori_ekle', $urun->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="action-icon-elegant" title="Favorilere Ekle"><i class="far fa-heart"></i></button>
            </form>
            @endif
            @if($urun->stoktaVarMi())
            <form method="post" action="{{ route('sepet_ekle', $urun->id) }}" class="d-inline">
                @csrf
                <input type="hidden" name="adet" value="1">
                <button type="submit" class="action-icon-elegant" title="Sepete Ekle"><i class="fas fa-shopping-cart"></i></button>
            </form>
            @endif
        </div>
    </div>
</div>
