@extends('admin.layout')

@section('title', 'Siparişler')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Siparişler</h2>
</div>
<form method="get" class="mb-3 row g-2">
    <div class="col-auto">
        <input type="text" name="ara" class="form-control" placeholder="Sipariş no, ad, e-posta..." value="{{ request('ara') }}">
    </div>
    <div class="col-auto">
        <select name="durum" class="form-select" onchange="this.form.submit()">
            <option value="">Tüm Durumlar</option>
            @foreach(\App\Models\Siparis::DURUM as $k => $v)
            <option value="{{ $k }}" {{ request('durum') == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary">Filtrele</button>
    </div>
</form>
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Sipariş No</th>
                <th>Müşteri</th>
                <th>Toplam</th>
                <th>Durum</th>
                <th>Tarih</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($siparisler as $s)
            <tr>
                <td>{{ $s->siparis_no }}</td>
                <td>{{ $s->ad }} {{ $s->soyad }}<br><small class="text-muted">{{ $s->email }}</small></td>
                <td>₺{{ number_format($s->toplam_tutar, 2, ',', '.') }}</td>
                <td><span class="badge bg-secondary">{{ \App\Models\Siparis::DURUM[$s->durum] ?? $s->durum }}</span></td>
                <td>{{ $s->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.siparis.show', $s->id) }}" class="btn btn-sm btn-outline-primary">Detay</a>
                    <a href="{{ route('admin.siparis.edit', $s->id) }}" class="btn btn-sm btn-outline-secondary">Düzenle</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $siparisler->withQueryString()->links() }}
@endsection
