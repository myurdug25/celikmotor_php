@extends('admin.layout')

@section('title', 'Kayıtlı Kartlar')

@section('content')
<h2 class="mb-4">Kayıtlı Kartlar</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Kart Adı</th><th>Son 4</th><th>Tip</th><th>Varsayılan</th></tr></thead>
        <tbody>
            @foreach($kartlar as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ e($k->user->username ?? '-') }}</td>
                <td>{{ e($k->kart_adi) }}</td>
                <td>****{{ e($k->son_dort) }}</td>
                <td>{{ \App\Models\KayitliKart::KART_TIPI[$k->kart_tipi] ?? $k->kart_tipi }}</td>
                <td>{{ $k->varsayilan ? 'Evet' : 'Hayır' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $kartlar->links() }}
@endsection
