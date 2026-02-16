@extends('admin.layout')

@section('title', 'Ödeme Seçenekleri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Ödeme Seçenekleri</h2>
    <a href="{{ route('admin.odeme.create') }}" class="btn btn-primary">Yeni Ödeme</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ad</th><th>Kart Gerekli</th><th>Sıra</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($odemeler as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->ad }}</td>
                <td>{{ $o->kart_gerekli ? 'Evet' : 'Hayır' }}</td>
                <td>{{ $o->sira }}</td>
                <td>{{ $o->aktif ? 'Evet' : 'Hayır' }}</td>
                <td>
                    <a href="{{ route('admin.odeme.edit', $o->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.odeme.destroy', $o->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $odemeler->links() }}
@endsection
