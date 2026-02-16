@extends('admin.layout')

@section('title', 'Sepetler')

@section('content')
<h2 class="mb-4">Sepetler</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Session</th><th>Ürün Sayısı</th><th>Tarih</th></tr></thead>
        <tbody>
            @foreach($sepetler as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->user_id ? e($s->user->username ?? '-') : '-' }}</td>
                <td>{{ e(\Illuminate\Support\Str::limit($s->session_key ?? '-', 20)) }}</td>
                <td>{{ $s->toplamUrunSayisi() }}</td>
                <td>{{ $s->created_at?->format('d.m.Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $sepetler->links() }}
@endsection
