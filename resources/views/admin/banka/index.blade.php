@extends('admin.layout')

@section('title', 'Bankalar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Bankalar</h2>
    <a href="{{ route('admin.banka.create') }}" class="btn btn-primary">Yeni Banka</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Ad</th><th>Sıra</th><th></th></tr></thead>
        <tbody>
            @foreach($bankalar as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->ad }}</td>
                <td>{{ $b->sira }}</td>
                <td>
                    <a href="{{ route('admin.banka.edit', $b->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    <form method="post" action="{{ route('admin.banka.destroy', $b->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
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
{{ $bankalar->links() }}
@endsection
