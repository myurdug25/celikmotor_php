<div class="product-card-listing-pro product-card-minimal">
    @if($urun->indirimli && $urun->eski_fiyat)
    <span class="product-badge product-badge-discount">%{{ $urun->fiyatDegisimYuzdesi() }}</span>
    @endif
    <div class="product-card-listing-pro__img-wrap position-relative {{ !$urun->stoktaVarMi() ? 'out-of-stock' : '' }}">
        <a href="{{ route('urun_detay', $urun->slug) }}" class="d-block ratio ratio-1x1 bg-white">
            @if($urun->resim)
            <img src="{{ asset('images/' . $urun->resim) }}" alt="{{ $urun->ad }}" class="object-fit-contain p-2" loading="lazy">
            @else
            <img src="https://via.placeholder.com/300x300/f8f9fa/adb5bd?text=Ürün" alt="{{ $urun->ad }}" class="object-fit-contain p-2" loading="lazy">
            @endif
        </a>
        @if($urun->stoktaVarMi())
        <span class="product-badge product-badge-kargo" title="Kargo"><i class="fas fa-truck"></i></span>
        @endif
    </div>
    <div class="product-card-listing-pro__body">
        <a href="{{ route('urun_detay', $urun->slug) }}" class="product-card-listing-pro__title text-decoration-none text-dark d-block mb-2">{{ \Illuminate\Support\Str::limit($urun->ad, 38) }}</a>

        @if($urun->bedenlerVarMi())
        @php $stoktaBedenler = $urun->bedenler()->where('stok_adedi', '>', 0)->orderBy('beden')->get(); @endphp
        <form id="sepet-form-{{ $urun->id }}" method="post" action="{{ route('sepet_ekle', $urun->id) }}" class="product-card-listing-pro__form">
            @csrf
            <input type="hidden" name="adet" value="1">
            <div class="beden-secim-kart-pro mb-2">
                <span class="beden-secim-label">Beden:</span>
                <div class="beden-pills">
                    @foreach($stoktaBedenler as $ub)
                    <label class="beden-pill">
                        <input type="radio" name="beden" value="{{ $ub->beden }}" {{ $loop->first ? 'checked' : '' }} required>
                        <span>{{ $ub->beden }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </form>
        <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
            <div class="product-card-listing-pro__price">
                @if($urun->indirimli && $urun->eski_fiyat)
                <span class="text-muted text-decoration-line-through small">₺{{ number_format($urun->eski_fiyat, 0) }}</span>
                @endif
                <span class="fw-bold text-danger">₺{{ number_format($urun->fiyat, 0) }}</span>
            </div>
            <div class="product-card-listing-pro__actions d-flex gap-1">
                <form method="post" action="{{ route('favori_ekle', $urun->id) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-outline-secondary rounded-circle p-1" title="Favorilere Ekle"><i class="far fa-heart"></i></button></form>
                <button type="submit" form="sepet-form-{{ $urun->id }}" class="btn btn-sm btn-danger rounded-pill px-2 py-1" title="Sepete Ekle"><i class="fas fa-shopping-cart me-0"></i></button>
            </div>
        </div>
        @else
        <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
            <div class="product-card-listing-pro__price">
                @if($urun->indirimli && $urun->eski_fiyat)
                <span class="text-muted text-decoration-line-through small">₺{{ number_format($urun->eski_fiyat, 0) }}</span>
                @endif
                <span class="fw-bold text-danger">₺{{ number_format($urun->fiyat, 0) }}</span>
            </div>
            <div class="product-card-listing-pro__actions d-flex gap-1">
                <form method="post" action="{{ route('favori_ekle', $urun->id) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-outline-secondary rounded-circle p-1" title="Favorilere Ekle"><i class="far fa-heart"></i></button></form>
                @if($urun->stoktaVarMi())
                <form method="post" action="{{ route('sepet_ekle', $urun->id) }}" class="d-inline">@csrf<input type="hidden" name="adet" value="1"><button type="submit" class="btn btn-sm btn-danger rounded-pill px-2 py-1" title="Sepete Ekle"><i class="fas fa-shopping-cart"></i></button></form>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
