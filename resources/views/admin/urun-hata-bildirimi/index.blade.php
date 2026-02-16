@extends('admin.layout')

@section('title', 'Ürün Hata Bildirimleri')

@section('content')
<h2 class="mb-4">Ürün Hata Bildirimleri</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ürün</th><th>Seçimler</th><th>Notlar</th><th>Tarih</th></tr></thead>
        <tbody>
            @foreach($bildirimler as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td><a href="{{ route('admin.urun.edit', $b->urun_id) }}">{{ $b->urun->ad ?? '-' }}</a></td>
                <td>{{ $b->secimler ?? '-' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($b->notlar ?? '-', 80) }}</td>
                <td>{{ $b->created_at?->format('d.m.Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $bildirimler->links() }}
@endsection
