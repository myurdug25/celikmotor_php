@extends('base')

@section('title', 'İptal / İade Talepleri')
@section('body_class', '')

@section('content')
<div class="container satici-page-wrap py-5">
    <div class="satici-page-header mb-4">
        <h1 class="satici-page-title"><i class="fas fa-undo-alt text-danger me-2"></i>İptal / İade Talepleri</h1>
        <p class="satici-page-subtitle">Müşterilerinizin iptal ve iade taleplerini buradan yönetebilirsiniz.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($talepler->isEmpty())
        <div class="alert alert-light text-center py-5">Henüz iptal veya iade talebi yok.</div>
    @else
        <div class="list-group">
            @foreach($talepler as $talep)
            <div class="list-group-item">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <strong>{{ $talep->siparisItem->urun->ad ?? 'Ürün' }}</strong> x{{ $talep->siparisItem->adet }}
                        @if($talep->siparisItem->beden)<span class="badge bg-light text-dark">{{ $talep->siparisItem->beden }}</span>@endif
                        <span class="badge bg-secondary">{{ $talep->tur === 'IPTAL' ? 'İptal' : 'İade' }}</span>
                    </div>
                    <span class="badge
                        @if($talep->durum === 'BEKLIYOR') bg-warning text-dark
                        @elseif($talep->durum === 'INCELENIYOR') bg-info
                        @elseif($talep->durum === 'ONAYLANDI') bg-success
                        @else bg-secondary
                        @endif
                    ">{{ $talep->durum_label }}</span>
                </div>
                <div class="text-muted small mb-2">
                    Müşteri: {{ $talep->musteri->name ?? '-' }} · Sipariş #{{ $talep->siparis->siparis_no }} · {{ $talep->created_at->format('d.m.Y H:i') }}
                </div>
                @if($talep->sebepler)
                    <div class="mb-2"><small><strong>Sebepler:</strong> {{ e($talep->sebepler) }}</small></div>
                @endif
                @if($talep->aciklama)
                    <div class="mb-2"><small><strong>Açıklama:</strong> {{ e($talep->aciklama) }}</small></div>
                @endif

                @if(in_array($talep->durum, ['BEKLIYOR', 'INCELENIYOR']))
                <form method="post" class="mt-3 pt-3 border-top">
                    @csrf
                    <input type="hidden" name="talep_id" value="{{ $talep->id }}">
                    <div class="mb-2">
                        <label class="form-label small">Satıcı notu (müşteriye gösterilir)</label>
                        <input type="text" name="satici_not" class="form-control form-control-sm" value="{{ e($talep->satici_not ?? '') }}" placeholder="Müşteriye iletilecek not" maxlength="500">
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" name="durum" value="{{ \App\Models\IptalIadeTalebi::DURUM_INCELENIYOR }}" class="btn btn-sm btn-info">İnceleniyor</button>
                        <button type="submit" name="durum" value="{{ \App\Models\IptalIadeTalebi::DURUM_ONAYLANDI }}" class="btn btn-sm btn-success">Onayla</button>
                        <button type="submit" name="durum" value="{{ \App\Models\IptalIadeTalebi::DURUM_REDDEDILDI }}" class="btn btn-sm btn-outline-danger">Reddet</button>
                    </div>
                </form>
                @elseif($talep->satici_not)
                    <div class="mt-2"><small><strong>Satıcı notu:</strong> {{ e($talep->satici_not) }}</small></div>
                @endif
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
