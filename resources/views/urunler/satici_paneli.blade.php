@extends('base')

@section('title', 'Satıcı Paneli')

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-store text-danger me-2"></i>Satıcı Paneli</h1>
        <p class="satici-page-subtitle">Hoş geldiniz, <strong>{{ e(auth()->user()->name ?: auth()->user()->username) }}</strong>. Ürünlerinizi yönetin, satışlarınızı takip edin.</p>
    </div>
    <div class="satici-stats-row">
        <div class="satici-stat-card">
            <div class="satici-stat-value">{{ $urun_sayisi ?? 0 }}</div>
            <div class="satici-stat-label">Ürünüm</div>
        </div>
        <div class="satici-stat-card">
            <div class="satici-stat-value">{{ $toplam_satilan_adet ?? 0 }}</div>
            <div class="satici-stat-label">Satılan Adet</div>
        </div>
        <div class="satici-stat-card primary">
            <div class="satici-stat-value">₺{{ number_format($toplam_ciro ?? 0, 0, ',', '.') }}</div>
            <div class="satici-stat-label">Ciro</div>
        </div>
        <div class="satici-stat-card">
            <div class="satici-stat-value">{{ $siparis_sayisi ?? 0 }}</div>
            <div class="satici-stat-label">Sipariş</div>
        </div>
    </div>
    <div class="satici-actions-bar">
        <a href="{{ route('satici_urun_ekle') }}" class="satici-btn-primary"><i class="fas fa-plus"></i> Ürün Ekle</a>
        <a href="{{ route('satici_siparisler') }}" class="satici-btn-outline"><i class="fas fa-shopping-cart"></i> Siparişler</a>
        <a href="{{ route('satici_satislarim') }}" class="satici-btn-outline"><i class="fas fa-chart-line"></i> Satışlarım</a>
        <a href="{{ route('satici_taksit_ayarlari') }}" class="satici-btn-outline"><i class="fas fa-credit-card"></i> Taksit Ayarları</a>
        <a href="{{ route('satici_iptal_talepleri') }}" class="satici-btn-outline"><i class="fas fa-undo-alt"></i> İptal/İade Talepleri</a>
    </div>
    <div class="satici-card">
        <div class="satici-card-header"><i class="fas fa-box me-2"></i>Benim Ürünlerim (son 10)</div>
        <div class="satici-card-body">
            @if(($son_urunler ?? collect())->isEmpty())
            <div class="satici-empty-state">
                <div class="icon"><i class="fas fa-box-open"></i></div>
                <p class="mb-0">Henüz ürün eklemediniz.</p>
                <a href="{{ route('satici_urun_ekle') }}" class="satici-btn-primary mt-3 d-inline-flex">İlk Ürünü Ekle</a>
            </div>
            @else
            <div class="table-responsive">
                <table class="satici-table">
                    <thead>
                        <tr><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th style="width:180px;">İşlem</th></tr>
                    </thead>
                    <tbody>
                        @foreach($son_urunler ?? [] as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($u->resim)
                                    <img src="{{ asset('images/' . $u->resim) }}" alt="" class="satici-product-preview">
                                    @else
                                    <div class="satici-product-preview bg-light d-flex align-items-center justify-content-center"><i class="fas fa-image text-muted"></i></div>
                                    @endif
                                    <span>{{ e(\Illuminate\Support\Str::limit($u->ad, 35)) }}</span>
                                </div>
                            </td>
                            <td>{{ e($u->kategori->ad ?? '-') }}</td>
                            <td><strong>₺{{ number_format($u->fiyat ?? 0, 2, ',', '.') }}</strong></td>
                            <td>{{ $u->toplamBedenStogu() ?: $u->stok_adedi }}</td>
                            <td>
                                <a href="{{ route('urun_detay', $u->slug) }}" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="fas fa-external-link-alt"></i></a>
                                <a href="{{ route('satici_urun_duzenle', $u->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="post" action="{{ route('satici_urun_sil', $u->id) }}" class="d-inline" onsubmit="return confirm('Bu ürünü silmek istediğinize emin misiniz?')">@csrf<button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                            </td>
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
