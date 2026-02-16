@extends('admin.layout')

@section('title', 'Satıcı Mesajları')

@section('content')
<h2 class="mb-4">Satıcı Mesajları</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Başlık</th><th>Okundu</th><th>Tarih</th><th></th></tr></thead>
        <tbody>
            @foreach($mesajlar as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ e($m->user->username ?? '-') }}</td>
                <td>{{ e(\Illuminate\Support\Str::limit($m->baslik, 40)) }}</td>
                <td>{{ $m->okundu ? 'Evet' : 'Hayır' }}</td>
                <td>{{ $m->created_at?->format('d.m.Y') }}</td>
                <td>
                    <form method="post" action="{{ route('admin.satici-mesaj.update', $m->id) }}" class="d-inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="okundu" value="{{ $m->okundu ? '0' : '1' }}">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">{{ $m->okundu ? 'Okunmadı yap' : 'Okundu yap' }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $mesajlar->links() }}
@endsection
