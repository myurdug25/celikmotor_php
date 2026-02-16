@php $idPrefix = $id_prefix ?? ''; $k = $kategori ?? null; @endphp
@if($k)
<div class="category-sidebar sticky-top">
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterFiyat" aria-expanded="true">
            <span>Fiyat Aralığı</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show" id="{{ $idPrefix }}filterFiyat">
            <form method="get" id="formFiyat{{ $idPrefix }}">
                @foreach($secili_markalar ?? [] as $m)<input type="hidden" name="marka[]" value="{{ $m }}">@endforeach
                <input type="hidden" name="siralama" value="{{ $siralama ?? '' }}">
                <input type="hidden" name="alt_kategori" value="{{ request('alt_kategori', '') }}">
                @if($secili_beden ?? null)<input type="hidden" name="beden" value="{{ $secili_beden }}">@endif
                @if($secili_kime_gore ?? null)<input type="hidden" name="kime_gore" value="{{ $secili_kime_gore }}">@endif
                <div class="row g-2 mb-2">
                    <div class="col-6"><input type="number" name="min_fiyat" class="form-control form-control-sm" placeholder="Min" value="{{ $min_fiyat ?? '' }}" min="0" step="100"></div>
                    <div class="col-6"><input type="number" name="max_fiyat" class="form-control form-control-sm" placeholder="Max" value="{{ $max_fiyat ?? '' }}" min="0" step="100"></div>
                </div>
                <p class="small text-muted mb-2">₺{{ number_format($fiyat_min_global ?? 0, 0) }} - ₺{{ number_format($fiyat_max_global ?? 100000, 0) }}</p>
                <button type="submit" class="btn btn-sm btn-outline-dark w-100">Uygula</button>
            </form>
        </div>
    </div>
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterKategori" aria-expanded="true">
            <span>Kategoriler</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show filter-scroll" id="{{ $idPrefix }}filterKategori">
            <ul class="filter-list">
                <li class="filter-list-item active"><a href="{{ route('kategori_detay', $k->slug) }}">{{ $k->ad }}</a></li>
                @foreach($alt_kategoriler ?? [] as $alt)
                <li class="filter-list-item">
                    <a href="{{ route('kategori_detay', $k->slug) }}?alt_kategori={{ $alt->slug }}@foreach($secili_markalar ?? [] as $m)&marka[]={{ $m }}@endforeach&min_fiyat={{ $min_fiyat ?? '' }}&max_fiyat={{ $max_fiyat ?? '' }}&siralama={{ $siralama ?? '' }}">{{ $alt->ad }}</a>
                </li>
                @endforeach
                @foreach($ust_kategoriler ?? [] as $uk)
                @if($uk->id != $k->id)
                <li class="filter-list-item"><a href="{{ route('kategori_detay', $uk->slug) }}">{{ $uk->ad }}</a></li>
                @endif
                @endforeach
            </ul>
        </div>
    </div>
    @if(($bedenler_sidebar ?? collect())->where('urun_sayisi', '>', 0)->isNotEmpty())
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterBeden" aria-expanded="true">
            <span>Beden</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show filter-scroll" id="{{ $idPrefix }}filterBeden">
            <ul class="filter-list">
                <li class="filter-list-item {{ !($secili_beden ?? null) ? 'active' : '' }}">
                    @php $q = collect(request()->query())->except('beden','page')->filter()->all(); @endphp
                    <a href="{{ route('kategori_detay', $k->slug) }}{{ $q ? '?'.http_build_query($q) : '' }}">Tüm Bedenler</a>
                </li>
                @foreach($bedenler_sidebar as $b)
                @if(($b['urun_sayisi'] ?? 0) > 0)
                <li class="filter-list-item {{ ($secili_beden ?? null) == ($b['beden'] ?? $b['label']) ? 'active' : '' }}">
                    <a href="{{ route('kategori_detay', $k->slug) }}?beden={{ $b['beden'] ?? $b['label'] }}{{ request('alt_kategori') ? '&alt_kategori='.request('alt_kategori') : '' }}@foreach($secili_markalar ?? [] as $m)&marka[]={{ $m }}@endforeach{{ ($secili_kime_gore ?? null) ? '&kime_gore='.$secili_kime_gore : '' }}" class="filter-item-with-count">
                        <span>{{ $b['label'] ?? $b['beden'] }}</span>
                        <span class="filter-count">({{ $b['urun_sayisi'] }})</span>
                    </a>
                </li>
                @endif
                @endforeach
            </ul>
        </div>
    </div>
    @endif
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterKimeGore" aria-expanded="true">
            <span>Kime Göre</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show filter-scroll" id="{{ $idPrefix }}filterKimeGore">
            <ul class="filter-list">
                <li class="filter-list-item {{ !($secili_kime_gore ?? null) ? 'active' : '' }}">
                    @php $q2 = collect(request()->query())->except('kime_gore','page')->filter()->all(); @endphp
                    <a href="{{ route('kategori_detay', $k->slug) }}{{ $q2 ? '?'.http_build_query($q2) : '' }}">Tümü</a>
                </li>
                @foreach($kime_gore_sidebar ?? [] as $kg)
                @if(($kg['urun_sayisi'] ?? 0) > 0)
                <li class="filter-list-item {{ ($secili_kime_gore ?? null) == ($kg['value'] ?? '') ? 'active' : '' }}">
                    <a href="{{ route('kategori_detay', $k->slug) }}?kime_gore={{ $kg['value'] ?? '' }}{{ request('alt_kategori') ? '&alt_kategori='.request('alt_kategori') : '' }}@foreach($secili_markalar ?? [] as $m)&marka[]={{ $m }}@endforeach" class="filter-item-with-count">
                        <span>{{ $kg['label'] ?? '' }}</span>
                        <span class="filter-count">({{ $kg['urun_sayisi'] ?? 0 }})</span>
                    </a>
                </li>
                @endif
                @endforeach
            </ul>
        </div>
    </div>
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterMarka" aria-expanded="true">
            <span>Marka</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show filter-scroll" id="{{ $idPrefix }}filterMarka">
            <form method="get" id="formMarka{{ $idPrefix }}">
                <input type="hidden" name="min_fiyat" value="{{ $min_fiyat ?? '' }}">
                <input type="hidden" name="max_fiyat" value="{{ $max_fiyat ?? '' }}">
                <input type="hidden" name="siralama" value="{{ $siralama ?? '' }}">
                <input type="hidden" name="alt_kategori" value="{{ request('alt_kategori', '') }}">
                @if($secili_beden ?? null)<input type="hidden" name="beden" value="{{ $secili_beden }}">@endif
                @if($secili_kime_gore ?? null)<input type="hidden" name="kime_gore" value="{{ $secili_kime_gore }}">@endif
                <input type="text" class="form-control form-control-sm mb-2" placeholder="Marka ara..." id="markaAra{{ $idPrefix }}">
                <ul class="filter-list filter-list-checkbox">
                    @foreach($markalar_sidebar ?? [] as $marka)
                    <li class="filter-list-item">
                        <label class="filter-checkbox-label">
                            <input type="checkbox" name="marka[]" value="{{ $marka->id }}" form="formMarka{{ $idPrefix }}"
                                {{ in_array((string)$marka->id, $secili_markalar ?? []) ? 'checked' : '' }}
                                onchange="this.form.submit()">
                            <span>{{ $marka->ad }}</span>
                            <span class="text-muted small">({{ $marka->urunler_count ?? 0 }})</span>
                        </label>
                    </li>
                    @endforeach
                </ul>
            </form>
        </div>
    </div>
</div>
@endif
