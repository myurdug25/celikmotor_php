@extends('base')

@section('title', 'Siparişlerim')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Siparişlerim</h1>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Sipariş No</th><th>Tarih</th><th>Toplam</th><th>Durum</th><th></th></tr></thead>
            <tbody>
                @foreach($siparisler ?? [] as $s)
                <tr>
                    <td>{{ $s->siparis_no }}</td>
                    <td>{{ $s->created_at->format('d.m.Y') }}</td>
                    <td>₺{{ number_format($s->toplam_tutar, 2) }}</td>
                    <td>{{ $s->durum }}</td>
                    <td>
                        <a href="{{ route('siparis_detay', $s->siparis_no) }}" class="btn btn-sm btn-outline-primary">Detay</a>
                        <a href="{{ route('iptal_iade_index') }}" class="btn btn-sm btn-outline-danger ms-1">İptal/İade</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
