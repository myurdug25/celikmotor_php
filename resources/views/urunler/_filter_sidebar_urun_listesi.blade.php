@php $idPrefix = $id_prefix ?? ''; @endphp
<div class="category-sidebar sticky-top">
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterFiyat" aria-expanded="true">
            <span>Fiyat Aralığı</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show" id="{{ $idPrefix }}filterFiyat">
            <form method="get" id="formFiyat{{ $idPrefix }}">
                @foreach($secili_markalar ?? [] as $m)
                <input type="hidden" name="marka[]" value="{{ $m }}">
                @endforeach
                <input type="hidden" name="siralama" value="{{ $siralama ?? '' }}">
                @if($secili_kategori_id ?? null)<input type="hidden" name="kategori" value="{{ $secili_kategori_id }}">@endif
                @if($secili_satici_id ?? null)<input type="hidden" name="satici" value="{{ $secili_satici_id }}">@endif
                @if($secili_beden ?? null)<input type="hidden" name="beden" value="{{ $secili_beden }}">@endif
                @if($secili_kime_gore ?? null)<input type="hidden" name="kime_gore" value="{{ $secili_kime_gore }}">@endif
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <input type="number" name="min_fiyat" class="form-control form-control-sm" placeholder="Min" value="{{ $min_fiyat ?? '' }}" min="0" step="100">
                    </div>
                    <div class="col-6">
                        <input type="number" name="max_fiyat" class="form-control form-control-sm" placeholder="Max" value="{{ $max_fiyat ?? '' }}" min="0" step="100">
                    </div>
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
                <li class="filter-list-item {{ !($secili_kategori_id ?? null) ? 'active' : '' }}">
                    <a href="{{ route('urun_listesi') }}{{ ($secili_satici_id ?? null) || ($secili_beden ?? null) ? '?' : '' }}{{ ($secili_satici_id ?? null) ? 'satici='.$secili_satici_id : '' }}{{ ($secili_satici_id ?? null) && ($secili_beden ?? null) ? '&' : '' }}{{ ($secili_beden ?? null) ? 'beden='.$secili_beden : '' }}{{ ($secili_kime_gore ?? null) ? ((($secili_satici_id ?? null) || ($secili_beden ?? null)) ? '&' : '?') . 'kime_gore='.$secili_kime_gore : '' }}">Tüm Ürünler</a>
                </li>
                @foreach($ust_kategoriler ?? [] as $k)
                <li class="filter-list-item {{ ($secili_kategori_id ?? null) == $k->id ? 'active' : '' }}">
                    <a href="{{ route('urun_listesi') }}?kategori={{ $k->id }}{{ ($secili_satici_id ?? null) ? '&satici='.$secili_satici_id : '' }}{{ ($secili_beden ?? null) ? '&beden='.$secili_beden : '' }}{{ ($secili_kime_gore ?? null) ? '&kime_gore='.$secili_kime_gore : '' }}">{{ $k->ad }}</a>
                </li>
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
                    <a href="{{ route('urun_listesi') }}{{ ($secili_kategori_id ?? null) || ($secili_satici_id ?? null) || ($secili_kime_gore ?? null) ? '?' : '' }}{{ ($secili_kategori_id ?? null) ? 'kategori='.$secili_kategori_id : '' }}{{ ($secili_satici_id ?? null) ? (($secili_kategori_id ?? null) ? '&' : '').'satici='.$secili_satici_id : '' }}{{ ($secili_kime_gore ?? null) ? ((($secili_kategori_id ?? null) || ($secili_satici_id ?? null)) ? '&' : '').'kime_gore='.$secili_kime_gore : '' }}">Tüm Bedenler</a>
                </li>
                @foreach($bedenler_sidebar as $b)
                @if($b['urun_sayisi'] > 0)
                <li class="filter-list-item {{ ($secili_beden ?? null) == ($b['beden'] ?? $b['label']) ? 'active' : '' }}">
                    <a href="{{ route('urun_listesi') }}?beden={{ $b['beden'] ?? $b['label'] }}{{ ($secili_kategori_id ?? null) ? '&kategori='.$secili_kategori_id : '' }}{{ ($secili_satici_id ?? null) ? '&satici='.$secili_satici_id : '' }}{{ ($secili_kime_gore ?? null) ? '&kime_gore='.$secili_kime_gore : '' }}" class="filter-item-with-count">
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
                    <a href="{{ route('urun_listesi') }}{{ ($secili_kategori_id ?? null) || ($secili_satici_id ?? null) || ($secili_beden ?? null) ? '?' : '' }}{{ ($secili_kategori_id ?? null) ? 'kategori='.$secili_kategori_id : '' }}{{ ($secili_satici_id ?? null) ? (($secili_kategori_id ?? null) ? '&' : '').'satici='.$secili_satici_id : '' }}{{ ($secili_beden ?? null) ? ((($secili_kategori_id ?? null) || ($secili_satici_id ?? null)) ? '&' : '').'beden='.$secili_beden : '' }}">Tümü</a>
                </li>
                @foreach($kime_gore_sidebar ?? [] as $kg)
                @if(($kg['urun_sayisi'] ?? 0) > 0)
                <li class="filter-list-item {{ ($secili_kime_gore ?? null) == ($kg['value'] ?? '') ? 'active' : '' }}">
                    <a href="{{ route('urun_listesi') }}?kime_gore={{ $kg['value'] ?? '' }}{{ ($secili_kategori_id ?? null) ? '&kategori='.$secili_kategori_id : '' }}{{ ($secili_satici_id ?? null) ? '&satici='.$secili_satici_id : '' }}{{ ($secili_beden ?? null) ? '&beden='.$secili_beden : '' }}" class="filter-item-with-count">
                        <span>{{ $kg['label'] ?? '' }}</span>
                        <span class="filter-count">({{ $kg['urun_sayisi'] ?? 0 }})</span>
                    </a>
                </li>
                @endif
                @endforeach
            </ul>
        </div>
    </div>
    @if(($saticilar_sidebar ?? collect())->isNotEmpty())
    <div class="filter-block">
        <h6 class="filter-block-title" data-bs-toggle="collapse" data-bs-target="#{{ $idPrefix }}filterSatici" aria-expanded="true">
            <span>Satıcılar</span>
            <i class="fas fa-minus filter-toggle-icon"></i>
        </h6>
        <div class="collapse show filter-scroll" id="{{ $idPrefix }}filterSatici">
            <ul class="filter-list">
                <li class="filter-list-item {{ !($secili_satici_id ?? null) ? 'active' : '' }}">
                    <a href="{{ route('urun_listesi') }}{{ ($secili_kategori_id ?? null) || ($secili_beden ?? null) || ($secili_kime_gore ?? null) ? '?' : '' }}{{ ($secili_kategori_id ?? null) ? 'kategori='.$secili_kategori_id : '' }}{{ ($secili_beden ?? null) ? (($secili_kategori_id ?? null) ? '&' : '').'beden='.$secili_beden : '' }}{{ ($secili_kime_gore ?? null) ? ((($secili_kategori_id ?? null) || ($secili_beden ?? null)) ? '&' : '').'kime_gore='.$secili_kime_gore : '' }}">Tüm Satıcılar</a>
                </li>
                @foreach($saticilar_sidebar as $s)
                <li class="filter-list-item {{ ($secili_satici_id ?? null) == $s->id ? 'active' : '' }}">
                    <a href="{{ route('urun_listesi') }}?satici={{ $s->id }}{{ ($secili_kategori_id ?? null) ? '&kategori='.$secili_kategori_id : '' }}{{ ($secili_beden ?? null) ? '&beden='.$secili_beden : '' }}{{ ($secili_kime_gore ?? null) ? '&kime_gore='.$secili_kime_gore : '' }}" class="filter-item-with-count">
                        <span>{{ $s->name ?? $s->username ?? 'Satıcı' }}</span>
                        <span class="filter-count">({{ $s->satici_urunleri_count ?? 0 }})</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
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
                @if($secili_kategori_id ?? null)<input type="hidden" name="kategori" value="{{ $secili_kategori_id }}">@endif
                @if($secili_satici_id ?? null)<input type="hidden" name="satici" value="{{ $secili_satici_id }}">@endif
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
