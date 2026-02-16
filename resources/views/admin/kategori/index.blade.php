@extends('admin.layout')

@section('title', 'Kategoriler')

@section('content')
<div class="admin-page-header">
    <h2><i class="fas fa-folder me-2 text-primary"></i>Kategoriler</h2>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Yeni Kategori</a>
</div>
<div class="admin-table-card">
<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Görsel</th><th>ID</th><th>Ad</th><th>Slug</th><th>Üst Kategori</th><th>Aktif</th><th>Anasayfa</th><th>Anasayfa Sıra</th><th></th></tr></thead>
        <tbody>
            @foreach($kategoriler as $k)
            <tr>
                <td>
                    @if($k->resim ?? null)
                    <img src="{{ asset('images/' . $k->resim) }}" alt="{{ $k->ad }}" class="admin-thumb">
                    @else
                    <div class="admin-thumb-placeholder"><i class="fas fa-folder"></i></div>
                    @endif
                </td>
                <td>{{ $k->id }}</td>
                <td><strong>{{ $k->ad }}</strong></td>
                <td><code class="small">{{ $k->slug }}</code></td>
                <td>{{ $k->ustKategori->ad ?? '-' }}</td>
                <td><span class="badge {{ $k->aktif ? 'bg-success' : 'bg-secondary' }}">{{ $k->aktif ? 'Evet' : 'Hayır' }}</span></td>
                <td><span class="badge {{ $k->anasayfada_goster ? 'bg-info' : 'bg-light text-dark' }}">{{ $k->anasayfada_goster ? 'Evet' : 'Hayır' }}</span></td>
                <td>{{ $k->anasayfada_goster ? ($k->anasayfa_sira ?? 0) : '-' }}</td>
                <td>
                    <a href="{{ route('admin.kategori.edit', $k->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.kategori.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
</div>
{{ $kategoriler->links() }}
@endsection
