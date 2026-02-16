@extends('admin.layout')

@section('title', 'İndirim Kuponları')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>İndirim Kuponları</h2>
    <a href="{{ route('admin.kupon.create') }}" class="btn btn-primary">Yeni Kupon</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kod</th><th>Tür</th><th>Değer</th><th>Min. Tutar</th><th>Başlangıç</th><th>Bitiş</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($kuponlar as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td><strong>{{ $k->kod }}</strong></td>
                <td>{{ $k->indirim_turu === 'YUZDE' ? '%' : '₺' }}</td>
                <td>{{ $k->indirim_turu === 'YUZDE' ? $k->indirim_degeri . '%' : '₺' . number_format($k->indirim_degeri, 2) }}</td>
                <td>{{ $k->minimum_tutar ? '₺' . number_format($k->minimum_tutar, 2) : '-' }}</td>
                <td>{{ $k->baslangic_tarihi->format('d.m.Y') }}</td>
                <td>{{ $k->bitis_tarihi->format('d.m.Y') }}</td>
                <td>{{ $k->aktif ? 'Evet' : 'Hayır' }}</td>
                <td>
                    <a href="{{ route('admin.kupon.edit', $k->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.kupon.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $kuponlar->links() }}
@endsection
