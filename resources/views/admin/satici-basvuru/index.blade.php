@extends('admin.layout')

@section('title', 'Satıcı Başvuruları')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Satıcı Başvuruları</h2>
</div>
<form method="get" class="mb-3">
    <select name="durum" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
        <option value="">Tüm Durumlar</option>
        @foreach(\App\Models\SaticiBasvuru::DURUM as $k => $v)
        <option value="{{ $k }}" {{ request('durum') == $k ? 'selected' : '' }}>{{ $v }}</option>
        @endforeach
    </select>
</form>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>E-posta</th><th>Durum</th><th>Tarih</th><th></th></tr></thead>
        <tbody>
            @foreach($basvurular as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->user->name ?? '-' }} ({{ $b->user->username ?? '-' }})</td>
                <td>{{ $b->user->email ?? '-' }}</td>
                <td><span class="badge {{ $b->durum === 'ONAYLANDI' ? 'bg-success' : ($b->durum === 'REDDEDILDI' ? 'bg-danger' : 'bg-warning') }}">{{ \App\Models\SaticiBasvuru::DURUM[$b->durum] ?? $b->durum }}</span></td>
                <td>{{ $b->created_at->format('d.m.Y') }}</td>
                <td>
                    <a href="{{ route('admin.satici-basvuru.show', $b->id) }}" class="btn btn-sm btn-outline-primary">Detay</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $basvurular->withQueryString()->links() }}
@endsection
