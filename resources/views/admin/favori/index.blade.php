@extends('admin.layout')

@section('title', 'Favoriler')

@section('content')
<h2 class="mb-4">Favoriler</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Ürün</th><th>Tarih</th></tr></thead>
        <tbody>
            @foreach($favoriler as $f)
            <tr>
                <td>{{ $f->id }}</td>
                <td>{{ e($f->user->username ?? '-') }}</td>
                <td><a href="{{ route('admin.urun.edit', $f->urun_id) }}">{{ e(\Illuminate\Support\Str::limit($f->urun->ad ?? '-', 40)) }}</a></td>
                <td>{{ $f->created_at?->format('d.m.Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $favoriler->links() }}
@endsection
