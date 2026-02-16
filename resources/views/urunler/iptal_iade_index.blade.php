@extends('base')

@section('title', 'İptal ve İade Taleplerim')
@section('body_class', 'hesabim-page-body')

@section('content')
<div class="container hesabim-container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0"><i class="fas fa-undo-alt text-danger me-2"></i>İptal ve İade Taleplerim</h1>
        <a href="{{ route('siparislerim') }}" class="btn btn-outline-dark btn-sm"><i class="fas fa-shopping-bag me-1"></i>Siparişlerim</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if($talepler->isEmpty())
        <div class="alert alert-light text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="mb-2">Henüz iptal veya iade talebiniz yok.</p>
            <p class="text-muted small mb-0">Siparişlerim sayfasından ürün seçip talep oluşturabilirsiniz.</p>
            <a href="{{ route('siparislerim') }}" class="btn btn-primary mt-3">Siparişlerime Git</a>
        </div>
    @else
        <div class="list-group">
            @foreach($talepler as $talep)
            <div class="list-group-item">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <strong>{{ $talep->siparisItem->urun->ad ?? 'Ürün' }}</strong>
                        <span class="text-muted">x{{ $talep->siparisItem->adet }}</span>
                        @if($talep->siparisItem->beden)
                            <span class="badge bg-light text-dark">Beden: {{ $talep->siparisItem->beden }}</span>
                        @endif
                    </div>
                    <span class="badge
                        @if($talep->durum === 'BEKLIYOR') bg-warning text-dark
                        @elseif($talep->durum === 'INCELENIYOR') bg-info
                        @elseif($talep->durum === 'ONAYLANDI') bg-success
                        @else bg-secondary
                        @endif
                    ">{{ $talep->durum_label }}</span>
                </div>
                <div class="mt-2 text-muted small">
                    Satıcı: {{ $talep->satici->name ?? '-' }} · Sipariş #{{ $talep->siparis->siparis_no ?? '' }} ·
                    {{ $talep->tur === 'IPTAL' ? 'İptal' : 'İade' }} · {{ $talep->created_at->format('d.m.Y H:i') }}
                </div>
                @if($talep->satici_not)
                    <div class="mt-2 alert alert-light py-2 mb-0"><small><strong>Satıcı notu:</strong> {{ e($talep->satici_not) }}</small></div>
                @endif
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
