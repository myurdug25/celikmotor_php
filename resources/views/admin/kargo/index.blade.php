@extends('admin.layout')

@section('title', 'Kargo Bilgileri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kargo Bilgileri</h2>
    <a href="{{ route('admin.kargo.create') }}" class="btn btn-primary">Yeni Kargo</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ad</th><th>Ücretsiz Min. (₺)</th><th>Kargo Ücreti (₺)</th><th>Teslimat</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($kargolar as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ $k->ad }}</td>
                <td>{{ $k->ucretsiz_kargo_minimum_tutar ? number_format($k->ucretsiz_kargo_minimum_tutar, 2) : '-' }}</td>
                <td>₺{{ number_format($k->kargo_ucreti ?? 0, 2, ',', '.') }}</td>
                <td>{{ $k->tahmini_teslimat_suresi ?? '-' }}</td>
                <td>{{ $k->aktif ? 'Evet' : 'Hayır' }}</td>
                <td>
                    <a href="{{ route('admin.kargo.edit', $k->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.kargo.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $kargolar->links() }}
@endsection
