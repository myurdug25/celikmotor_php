@extends('admin.layout')

@section('title', 'Koleksiyonlar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Koleksiyonlar</h2>
    <a href="{{ route('admin.koleksiyon.create') }}" class="btn btn-primary">Yeni Koleksiyon</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ad</th><th>Slug</th><th>Ürün Sayısı</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($koleksiyonlar as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ $k->ad }}</td>
                <td>{{ $k->slug }}</td>
                <td>{{ $k->urunler_count ?? 0 }}</td>
                <td>{{ $k->aktif ? 'Evet' : 'Hayır' }}</td>
                <td>
                    <a href="{{ route('admin.koleksiyon.edit', $k->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.koleksiyon.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $koleksiyonlar->links() }}
@endsection
