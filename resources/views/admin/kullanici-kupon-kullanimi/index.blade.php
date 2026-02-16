@extends('admin.layout')

@section('title', 'Kupon Kullanımları')

@section('content')
<h2 class="mb-4">Kullanıcı Kupon Kullanımları</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Kupon</th><th>Sipariş</th><th>Tarih</th></tr></thead>
        <tbody>
            @foreach($kullanimlar as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ e($k->user->username ?? '-') }}</td>
                <td>{{ e($k->kupon->kod ?? '-') }}</td>
                <td>{{ $k->siparis_id ? $k->siparis->siparis_no ?? $k->siparis_id : '-' }}</td>
                <td>{{ $k->created_at?->format('d.m.Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $kullanimlar->links() }}
@endsection
