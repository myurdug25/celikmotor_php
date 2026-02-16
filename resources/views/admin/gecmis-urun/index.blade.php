@extends('admin.layout')

@section('title', 'Geçmiş Ürünler')

@section('content')
<h2 class="mb-4">Geçmiş Ürünler (Önceden Görüntülenen)</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Ürün</th><th>Tarih</th></tr></thead>
        <tbody>
            @foreach($gecmis as $g)
            <tr>
                <td>{{ $g->id }}</td>
                <td>{{ e($g->user->username ?? '-') }}</td>
                <td><a href="{{ route('admin.urun.edit', $g->urun_id) }}">{{ e(\Illuminate\Support\Str::limit($g->urun->ad ?? '-', 40)) }}</a></td>
                <td>{{ $g->baktigi_tarih?->format('d.m.Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $gecmis->links() }}
@endsection
