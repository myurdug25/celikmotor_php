@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Admin Dashboard</h2>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">Ürün</h5>
                <h3>{{ $stats['urun_sayisi'] ?? 0 }}</h3>
                <a href="{{ route('admin.urun.index') }}" class="small">Görüntüle</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">Sipariş</h5>
                <h3>{{ $stats['siparis_sayisi'] ?? 0 }}</h3>
                <a href="{{ route('admin.siparis.index') }}" class="small">Görüntüle</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">Kullanıcı</h5>
                <h3>{{ $stats['kullanici_sayisi'] ?? 0 }}</h3>
                <a href="{{ route('admin.kullanici.index') }}" class="small">Görüntüle</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-muted">Bekleyen Başvuru</h5>
                <h3>{{ $stats['bekleyen_basvuru'] ?? 0 }}</h3>
                <a href="{{ route('admin.satici-basvuru.index') }}" class="small">Görüntüle</a>
            </div>
        </div>
    </div>
</div>
<h5 class="mb-3">Son Siparişler</h5>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>Sipariş No</th><th>Müşteri</th><th>Tutar</th><th>Durum</th><th>Tarih</th><th></th></tr></thead>
        <tbody>
            @foreach($son_siparisler ?? [] as $s)
            <tr>
                <td>#{{ $s->siparis_no }}</td>
                <td>{{ $s->ad }} {{ $s->soyad }}</td>
                <td>₺{{ number_format($s->toplam_tutar, 2) }}</td>
                <td>{{ $s->durum }}</td>
                <td>{{ $s->created_at->format('d.m.Y H:i') }}</td>
                <td><a href="{{ route('admin.siparis.edit', $s->id) }}" class="btn btn-sm btn-outline-primary">Detay</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
