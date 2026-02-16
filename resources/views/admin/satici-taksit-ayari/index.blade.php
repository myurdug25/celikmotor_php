@extends('admin.layout')

@section('title', 'Satıcı Taksit Ayarları')

@section('content')
<h2 class="mb-4">Satıcı Taksit Ayarları</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Satıcı</th><th>Banka</th><th>Taksit</th><th>Faiz</th></tr></thead>
        <tbody>
            @foreach($ayarlar as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ e($a->satici->username ?? '-') }}</td>
                <td>{{ e($a->banka->ad ?? '-') }}</td>
                <td>{{ $a->taksit_sayisi }}x</td>
                <td>%{{ number_format($a->faiz_orani ?? 0, 1) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $ayarlar->links() }}
@endsection
