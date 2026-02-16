@extends('admin.layout')

@section('title', 'Sipariş Detay')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Sipariş: {{ $siparis->siparis_no }}</h2>
    <a href="{{ route('admin.siparis.edit', $siparis->id) }}" class="btn btn-primary">Düzenle</a>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Müşteri Bilgileri</div>
            <div class="card-body">
                <p><strong>Ad Soyad:</strong> {{ $siparis->ad }} {{ $siparis->soyad }}</p>
                <p><strong>E-posta:</strong> {{ $siparis->email }}</p>
                <p><strong>Telefon:</strong> {{ $siparis->telefon }}</p>
                <p><strong>Adres:</strong> {{ $siparis->adres }}, {{ $siparis->sehir }} {{ $siparis->posta_kodu }}</p>
                @if($siparis->user)
                <p><strong>Üye:</strong> <a href="{{ route('admin.kullanici.edit', $siparis->user_id) }}">{{ $siparis->user->name }} ({{ $siparis->user->username }})</a></p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Sipariş Bilgileri</div>
            <div class="card-body">
                <p><strong>Durum:</strong> {{ \App\Models\Siparis::DURUM[$siparis->durum] ?? $siparis->durum }}</p>
                <p><strong>Kargo:</strong> {{ $siparis->kargoBilgisi->ad ?? '-' }}</p>
                <p><strong>Kargo Takip No:</strong> {{ $siparis->kargo_takip_no ?? '-' }}</p>
                <p><strong>Ödeme:</strong> {{ $siparis->odemeSecenegi->ad ?? '-' }}</p>
                @if($siparis->indirimKuponu)
                <p><strong>Kupon:</strong> {{ $siparis->indirimKuponu->kod }} (₺{{ number_format($siparis->indirim_tutari ?? 0, 2) }} indirim)</p>
                @endif
                <p><strong>Tarih:</strong> {{ $siparis->created_at->format('d.m.Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header">Sipariş Kalemleri</div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>Ürün</th><th>Beden</th><th>Adet</th><th>Birim Fiyat</th><th>Toplam</th><th>Satıcı Durum</th></tr></thead>
            <tbody>
                @foreach($siparis->urunler as $item)
                <tr>
                    <td><a href="{{ route('admin.urun.edit', $item->urun_id) }}">{{ $item->urun->ad ?? $item->urun_id }}</a></td>
                    <td>{{ $item->beden ?? '-' }}</td>
                    <td>{{ $item->adet }}</td>
                    <td>₺{{ number_format($item->birim_fiyat ?? 0, 2, ',', '.') }}</td>
                    <td>₺{{ number_format($item->toplam_fiyat ?? 0, 2, ',', '.') }}</td>
                    <td>{{ \App\Models\SiparisItem::DURUM[$item->satici_durum ?? 'BEKLEMEDE'] ?? $item->satici_durum }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <p><strong>Ara Toplam:</strong> ₺{{ number_format($siparis->toplam_tutar - ($siparis->kargo_ucreti ?? 0) + ($siparis->indirim_tutari ?? 0), 2, ',', '.') }}</p>
        <p><strong>Kargo Ücreti:</strong> ₺{{ number_format($siparis->kargo_ucreti ?? 0, 2, ',', '.') }}</p>
        @if(($siparis->indirim_tutari ?? 0) > 0)
        <p><strong>İndirim:</strong> -₺{{ number_format($siparis->indirim_tutari, 2, ',', '.') }}</p>
        @endif
        <p class="fs-5"><strong>Genel Toplam:</strong> ₺{{ number_format($siparis->toplam_tutar ?? 0, 2, ',', '.') }}</p>
    </div>
</div>
@endsection
