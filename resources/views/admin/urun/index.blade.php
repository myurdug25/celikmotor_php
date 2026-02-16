@extends('admin.layout')

@section('title', 'Ürünler')

@section('content')
<div class="admin-page-header">
    <h2><i class="fas fa-box me-2 text-primary"></i>Ürünler</h2>
    <a href="{{ route('admin.urun.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Yeni Ürün</a>
</div>
<form method="get" class="mb-3 row g-2">
    <div class="col-auto">
        <input type="text" name="ara" class="form-control" placeholder="Ara..." value="{{ request('ara') }}">
    </div>
    <div class="col-auto">
        <select name="kategori_id" class="form-select">
            <option value="">Tüm Kategoriler</option>
            @foreach($kategoriler as $k)
            <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->ad }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <select name="marka_id" class="form-select">
            <option value="">Tüm Markalar</option>
            @foreach($markalar as $m)
            <option value="{{ $m->id }}" {{ request('marka_id') == $m->id ? 'selected' : '' }}>{{ $m->ad }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter me-1"></i>Filtrele</button>
    </div>
</form>
<div class="admin-table-card">
<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Görsel</th>
                <th>ID</th>
                <th>Ad</th>
                <th>Kategori</th>
                <th>Marka</th>
                <th>Fiyat</th>
                <th>Stok</th>
                <th>Aktif</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($urunler as $u)
            <tr>
                <td>
                    @if($u->resim ?? null)
                    <img src="{{ asset('images/' . $u->resim) }}" alt="{{ $u->ad }}" class="admin-thumb">
                    @else
                    <div class="admin-thumb-placeholder"><i class="fas fa-box"></i></div>
                    @endif
                </td>
                <td>{{ $u->id }}</td>
                <td>{{ \Illuminate\Support\Str::limit($u->ad, 40) }}</td>
                <td>{{ $u->kategori->ad ?? '-' }}</td>
                <td>{{ $u->marka->ad ?? '-' }}</td>
                <td>₺{{ number_format($u->fiyat, 2, ',', '.') }}</td>
                <td>{{ $u->toplamBedenStogu() ?: $u->stok_adedi }}</td>
                <td><span class="badge {{ $u->aktif ? 'bg-success' : 'bg-secondary' }}">{{ $u->aktif ? 'Evet' : 'Hayır' }}</span></td>
                <td>
                    <a href="{{ route('urun_detay', $u->slug) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Görüntüle</a>
                    <a href="{{ route('admin.urun.edit', $u->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.urun.destroy', $u->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $urunler->withQueryString()->links() }}
@endsection
