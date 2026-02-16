@extends('admin.layout')

@section('title', 'Müşteriden Satıcıya Mesajlar')

@section('content')
<h2 class="mb-4">Müşteriden Satıcıya Mesajlar</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Müşteri</th><th>Satıcı</th><th>Ürün</th><th>Okundu</th><th>Tarih</th></tr></thead>
        <tbody>
            @foreach($mesajlar as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ e($m->user->username ?? '-') }}</td>
                <td>{{ e($m->satici->username ?? '-') }}</td>
                <td>{{ e(\Illuminate\Support\Str::limit($m->urun->ad ?? '-', 30)) }}</td>
                <td>{{ $m->okundu ? 'Evet' : 'Hayır' }}</td>
                <td>{{ $m->created_at?->format('d.m.Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $mesajlar->links() }}
@endsection
