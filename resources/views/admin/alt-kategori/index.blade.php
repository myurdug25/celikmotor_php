@extends('admin.layout')

@section('title', 'Alt Kategoriler')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Alt Kategoriler</h2>
    <a href="{{ route('admin.alt-kategori.create') }}" class="btn btn-primary">Yeni Alt Kategori</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ad</th><th>Slug</th><th>Kategori</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($altKategoriler as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->ad }}</td>
                <td>{{ $a->slug }}</td>
                <td>{{ $a->kategori->ad ?? '-' }}</td>
                <td>{{ $a->aktif ? 'Evet' : 'Hayır' }}</td>
                <td>
                    <a href="{{ route('admin.alt-kategori.edit', $a->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.alt-kategori.destroy', $a->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $altKategoriler->links() }}
@endsection
