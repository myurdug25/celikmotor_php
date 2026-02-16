@extends('admin.layout')

@section('title', 'Bannerlar')

@section('content')
<div class="admin-page-header">
    <h2><i class="fas fa-image me-2 text-primary"></i>Bannerlar</h2>
    <a href="{{ route('admin.banner.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Yeni Banner</a>
</div>
<div class="admin-table-card">
<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Görsel</th><th>ID</th><th>Başlık</th><th>Sayfa</th><th>Sıra</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($bannerlar as $b)
            <tr>
                <td>
                    @if($b->resim ?? null)
                    <img src="{{ asset('images/' . $b->resim) }}" alt="{{ $b->baslik }}" class="admin-thumb">
                    @else
                    <div class="admin-thumb-placeholder"><i class="fas fa-image"></i></div>
                    @endif
                </td>
                <td>{{ $b->id }}</td>
                <td><strong>{{ $b->baslik }}</strong></td>
                <td>{{ \App\Models\Banner::SAYFA_TURU[$b->sayfa_turu] ?? $b->sayfa_turu }}</td>
                <td>{{ $b->sira }}</td>
                <td><span class="badge {{ $b->aktif ? 'bg-success' : 'bg-secondary' }}">{{ $b->aktif ? 'Evet' : 'Hayır' }}</span></td>
                <td>
                    <a href="{{ route('admin.banner.edit', $b->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.banner.destroy', $b->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $bannerlar->links() }}
@endsection
