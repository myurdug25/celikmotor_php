@extends('base')

@section('title', 'Sipariş #' . ($siparis->siparis_no ?? ''))
@section('body_class', 'siparis-detay-body')

@section('content')
<div class="siparis-detay-modern">
    <div class="siparis-detay-header">
        <h1 class="siparis-detay-title">Sipariş #{{ $siparis->siparis_no }}</h1>
        <span class="siparis-durum-badge siparis-durum-{{ strtolower($siparis->durum ?? 'beklemede') }}">{{ $siparis->durum ?? 'Beklemede' }}</span>
    </div>
    <div class="siparis-detay-grid">
        <div class="siparis-detay-main">
            <div class="siparis-detay-card">
                <h3 class="siparis-card-title">Sipariş Özeti</h3>
                <div class="siparis-urunler-list">
                    @foreach($siparis->urunler ?? [] as $item)
                    @php
                        $talepVar = \App\Models\IptalIadeTalebi::where('siparis_item_id', $item->id)->whereIn('durum', ['BEKLIYOR','INCELENIYOR'])->exists();
                        $talepYapilabilir = ($item->urun->satici_id ?? null) && !$talepVar && !in_array($siparis->durum ?? '', ['IPTAL']);
                    @endphp
                    <div class="siparis-urun-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="siparis-urun-info flex-grow-1">
                            <span class="siparis-urun-ad">{{ $item->urun->ad ?? 'Ürün' }}</span>
                            <span class="siparis-urun-meta">x{{ $item->adet }} @if($item->beden)({{ $item->beden }})@endif</span>
                            @if($item->urun->satici_id)
                                <div class="text-muted small mt-1">Satıcı: {{ $item->urun->satici->name ?? '-' }}</div>
                            @endif
                        </div>
                        <span class="siparis-urun-fiyat">₺{{ number_format($item->toplam_fiyat ?? 0, 2, ',', '.') }}</span>
                        @if($talepYapilabilir)
                            <a href="{{ route('iptal_iade_olustur', $item->id) }}" class="btn btn-outline-danger btn-sm">İptal/İade Talep Et</a>
                        @elseif($talepVar)
                            <span class="badge bg-info">Talep mevcut</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <aside class="siparis-detay-sidebar">
            <div class="siparis-detay-card">
                <div class="siparis-ozet-row">
                    <span>Toplam</span>
                    <span class="siparis-toplam-fiyat">₺{{ number_format($siparis->toplam_tutar ?? 0, 2, ',', '.') }}</span>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
