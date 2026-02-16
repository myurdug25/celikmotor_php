@extends('base')

@section('title', 'Satışlarım')

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-chart-line text-danger me-2"></i>Satışlarım</h1>
        <p class="satici-page-subtitle">Toplam <strong>{{ $toplam_adet ?? 0 }}</strong> adet satış, <strong>₺{{ number_format($toplam_ciro ?? 0, 2, ',', '.') }}</strong> ciro</p>
    </div>
    <div class="satici-stats-row">
        <div class="satici-stat-card">
            <div class="satici-stat-value">{{ $toplam_adet ?? 0 }}</div>
            <div class="satici-stat-label">Satılan Adet</div>
        </div>
        <div class="satici-stat-card primary">
            <div class="satici-stat-value">₺{{ number_format($toplam_ciro ?? 0, 2, ',', '.') }}</div>
            <div class="satici-stat-label">Toplam Ciro</div>
        </div>
    </div>
    <div class="satici-card">
        <div class="satici-card-header"><i class="fas fa-list me-2"></i>Sipariş Kalemleri</div>
        <div class="satici-card-body">
            @if(empty($kalemler) || count($kalemler ?? []) === 0)
            <div class="satici-empty-state">
                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                <p class="mb-0">Henüz satış bulunmuyor.</p>
            </div>
            @else
            <div class="table-responsive mb-4">
                <table class="satici-table">
                    <thead>
                        <tr><th>Sipariş</th><th>Ürün</th><th>Adet</th><th>Tutar</th></tr>
                    </thead>
                    <tbody>
                        @foreach($kalemler ?? [] as $k)
                        <tr>
                            <td><code>{{ e($k->siparis->siparis_no ?? '-') }}</code></td>
                            <td>{{ e(\Illuminate\Support\Str::limit($k->urun->ad ?? '-', 40)) }}</td>
                            <td>{{ $k->adet }}</td>
                            <td><strong>₺{{ number_format($k->toplam_fiyat ?? 0, 2, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h5 class="satici-form-section-title">Ürün Bazında Özet</h5>
            <div class="table-responsive">
                <table class="satici-table">
                    <thead>
                        <tr><th>Ürün</th><th>Adet</th><th>Tutar</th><th>Sipariş Sayısı</th></tr>
                    </thead>
                    <tbody>
                        @foreach($urun_bazinda ?? [] as $u)
                        <tr>
                            <td><a href="{{ route('urun_detay', $u->slug ?? '#') }}" class="text-decoration-none">{{ e(\Illuminate\Support\Str::limit($u->ad ?? '-', 40)) }}</a></td>
                            <td>{{ $u->adet ?? 0 }}</td>
                            <td><strong>₺{{ number_format($u->tutar ?? 0, 2, ',', '.') }}</strong></td>
                            <td>{{ $u->siparis_sayisi ?? 0 }}</td>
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
