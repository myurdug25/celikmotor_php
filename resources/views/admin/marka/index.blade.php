@extends('admin.layout')

@section('title', 'Markalar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Markalar</h2>
    <a href="{{ route('admin.marka.create') }}" class="btn btn-primary">Yeni Marka</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ad</th><th>Aktif</th><th></th></tr></thead>
        <tbody>
            @foreach($markalar as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->ad }}</td>
                <td>{{ $m->aktif ? 'Evet' : 'Hayır' }}</td>
                <td>
                    <a href="{{ route('admin.marka.edit', $m->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.marka.destroy', $m->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $markalar->links() }}
@endsection
