@extends('base')

@section('title', 'Siparişler')

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-shopping-cart text-danger me-2"></i>Gelen Siparişler</h1>
        <p class="satici-page-subtitle">Size ait ürünlerin bulunduğu siparişleri görüntüleyin ve yönetin.</p>
    </div>
    <div class="satici-card">
        <div class="satici-card-header"><i class="fas fa-receipt me-2"></i>Sipariş Listesi</div>
        <div class="satici-card-body">
            @if(empty($siparisler_with_toplam) || count($siparisler_with_toplam ?? []) === 0)
            <div class="satici-empty-state">
                <div class="icon"><i class="fas fa-inbox"></i></div>
                <p class="mb-0">Henüz sipariş bulunmuyor.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="satici-table">
                    <thead>
                        <tr><th>Sipariş No</th><th>Müşteri</th><th>Tarih</th><th>Benim Tutar</th><th style="width:120px;">İşlem</th></tr>
                    </thead>
                    <tbody>
                        @foreach($siparisler_with_toplam ?? [] as $row)
                        <tr>
                            <td><code>{{ e($row->siparis->siparis_no ?? '') }}</code></td>
                            <td>{{ e($row->siparis->ad ?? '') }} {{ e($row->siparis->soyad ?? '') }}</td>
                            <td>{{ $row->siparis->created_at?->format('d.m.Y H:i') }}</td>
                            <td><strong>₺{{ number_format($row->benim_toplam ?? 0, 2, ',', '.') }}</strong></td>
                            <td><a href="{{ route('satici_siparis_detay', $row->siparis->siparis_no) }}" class="satici-btn-outline" style="padding:0.4rem 0.75rem;font-size:0.85rem;"><i class="fas fa-eye me-1"></i>Detay</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
