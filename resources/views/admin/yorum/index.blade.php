@extends('admin.layout')

@section('title', 'Yorumlar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Yorumlar</h2>
</div>
<form method="get" class="mb-3">
    <select name="onaylandi" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
        <option value="">Tümü</option>
        <option value="1" {{ request('onaylandi') === '1' ? 'selected' : '' }}>Onaylı</option>
        <option value="0" {{ request('onaylandi') === '0' ? 'selected' : '' }}>Onaysız</option>
    </select>
</form>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ürün</th><th>İsim</th><th>Başlık</th><th>Puan</th><th>Onaylı</th><th>Tarih</th><th></th></tr></thead>
        <tbody>
            @foreach($yorumlar as $y)
            <tr>
                <td>{{ $y->id }}</td>
                <td><a href="{{ route('urun_detay', $y->urun->slug ?? '#') }}">{{ \Illuminate\Support\Str::limit($y->urun->ad ?? '-', 30) }}</a></td>
                <td>{{ $y->isim }}</td>
                <td>{{ \Illuminate\Support\Str::limit($y->baslik, 40) }}</td>
                <td>{{ $y->puan }}/5</td>
                <td>{{ $y->onaylandi ? 'Evet' : 'Hayır' }}</td>
                <td>{{ $y->created_at->format('d.m.Y') }}</td>
                <td>
                    <a href="{{ route('admin.yorum.edit', $y->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.yorum.destroy', $y->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $yorumlar->withQueryString()->links() }}
@endsection
